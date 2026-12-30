<?php
/**
 * Fonctions partagées par contact.php, paiement.php et webhook-stripe.php.
 * EXPEDITEUR doit rester une adresse du domaine du site, jamais une adresse Gmail :
 * les messages seraient refusés ou classés en indésirables.
 */
declare(strict_types=1);

const DESTINATAIRE = 'assopourflavie@gmail.com';
const EXPEDITEUR = 'noreply@associationpourf-lavie.fr';

/** Répond en JSON au JavaScript du site, ou par une redirection si le navigateur n'en a pas. */
function repondre(int $code, bool $ok, string $redirection, array $plus = []): never
{
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok] + $plus);
    } else {
        header('Location: ' . $redirection, true, 303);
    }
    exit;
}

/** Limite les envois par adresse IP. L'IP n'est stockée que sous forme d'empreinte. */
function tropDEnvois(string $formulaire, int $maxParHeure): bool
{
    $cle = hash('sha256', __DIR__ . $formulaire . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $f = @fopen(sys_get_temp_dir() . '/pflv_' . $cle, 'c+');
    if ($f === false) {
        return false;
    }
    flock($f, LOCK_EX);
    $limite = time() - 3600;
    $envois = array_filter(
        array_map('intval', explode(',', (string) stream_get_contents($f))),
        static fn (int $t): bool => $t > $limite
    );
    $trop = count($envois) >= $maxParHeure;
    if (!$trop) {
        $envois[] = time();
    }
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, implode(',', $envois));
    fclose($f);
    return $trop;
}

function champ(string $nom, int $max): string
{
    $v = $_POST[$nom] ?? '';
    if (!is_string($v) || preg_match('//u', $v) !== 1) {
        return '';
    }
    $v = trim($v);
    return strlen($v) <= $max * 4 ? $v : '';
}

/** Retire les retours à la ligne et caractères de contrôle (injection d'en-têtes). */
function ligne(string $v): string
{
    return trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v));
}

function envoyerMail(string $destinataire, string $sujet, string $corps, string $repondreA): bool
{
    return mail(
        $destinataire,
        '=?UTF-8?B?' . base64_encode($sujet) . '?=',
        chunk_split(base64_encode($corps)),
        [
            'From' => '"Association Pour (F) la vie" <' . EXPEDITEUR . '>',
            'Reply-To' => $repondreA,
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64',
        ],
        '-f' . EXPEDITEUR
    );
}

/** Lit les clés Stripe, rangées un dossier au-dessus du site pour ne jamais être servies. */
function configStripe(): ?array
{
    $fichier = dirname(__DIR__) . '/config-stripe.php';
    $config = is_file($fichier) ? require $fichier : null;
    if (!is_array($config)) {
        error_log('Stripe : config-stripe.php est absent ou incorrect.');
        return null;
    }
    return $config;
}
