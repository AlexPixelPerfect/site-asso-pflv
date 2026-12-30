<?php
/**
 * Version HTML du mail de bienvenue des adhérents. Sa version texte est dans webhook-stripe.php :
 * garder les deux textes identiques. Tableaux et styles en ligne : Gmail et Outlook l'exigent.
 */
declare(strict_types=1);

function htmlAdhesion(string $site, string $prenom, string $nom, string $montant, string $fin): string
{
    $e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    [$site, $prenom, $nom, $montant, $fin] = array_map($e, [rtrim($site, '/'), $prenom, $nom, $montant, $fin]);
    $contact = DESTINATAIRE;
    $titre = "font-family:'Sigmar One','Arial Black',Arial,sans-serif;font-weight:400";
    $texte = 'font-family:ABeeZee,Arial,sans-serif;font-size:17px;line-height:1.6;color:#3b1f2e';
    $lien = 'color:#3b1f2e;text-decoration:underline';

    return <<<HTML
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>Bienvenue dans l’association Pour (F) la vie</title>
<style>
@media (max-width: 480px) {
  .marge { padding-left: 22px !important; padding-right: 22px !important; }
  .carte { padding: 22px 20px !important; }
  .titre { font-size: 26px !important; }
}
</style>
</head>
<body style="margin:0;padding:0;background-color:#fff4d6">
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all">Votre adhésion est enregistrée, elle est valable jusqu’au {$fin}.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fff4d6">
<tr><td align="center" style="padding:24px 10px">
<!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="max-width:600px;background-color:#ffffff;border-radius:18px;overflow:hidden">
<tr><td align="center" bgcolor="#fef5d2" style="{$titre};font-size:24px;color:#b8186c">
<img src="{$site}/email/banniere.jpg" width="600" alt="Association Pour (F) la vie" style="display:block;width:100%;height:auto;border:0">
</td></tr>
<tr><td class="marge" style="padding:28px 44px 0;{$texte}">
<h1 class="titre" style="margin:0 0 20px;{$titre};font-size:32px;line-height:1.24;color:#b8186c">Bienvenue dans l’association&nbsp;!</h1>
<p style="margin:0 0 14px">Bonjour {$prenom},</p>
<p style="margin:0">Merci&nbsp;! Votre adhésion à l’association Pour (F) la vie est enregistrée.</p>
</td></tr>
<tr><td class="marge" style="padding:28px 44px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#b8186c" style="background-color:#b8186c;border:4px solid #f2db00;border-radius:18px;border-collapse:separate">
<tr><td class="carte" style="padding:26px 28px;font-family:ABeeZee,Arial,sans-serif;font-size:15px;line-height:1.5;color:#ffffff">
<p style="margin:0;color:#ffffff">Carte d’adhérent</p>
<p style="margin:4px 0 24px;{$titre};font-size:26px;line-height:1.25;color:#ffffff;word-break:break-word">{$nom}</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
<td valign="top" style="font-family:ABeeZee,Arial,sans-serif;font-size:15px;line-height:1.5;color:#ffffff">Valable jusqu’au<br><strong style="font-size:19px;color:#f2db00">{$fin}</strong></td>
<td valign="top" align="right" style="font-family:ABeeZee,Arial,sans-serif;font-size:15px;line-height:1.5;color:#ffffff">Montant réglé<br><strong style="font-size:19px;color:#f2db00;white-space:nowrap">{$montant}</strong></td>
</tr></table>
</td></tr></table>
</td></tr>
<tr><td class="marge" style="padding:0 44px 12px;{$texte}">
<p style="margin:0 0 14px">Votre adhésion ne se renouvelle pas automatiquement&nbsp;: aucun autre prélèvement ne sera effectué.</p>
<p style="margin:0 0 14px">Merci de ne pas répondre directement à cet e-mail, envoyé automatiquement. Une question&nbsp;? Écrivez-nous à <a href="mailto:{$contact}" style="color:#b8186c">{$contact}</a>.</p>
<p style="margin:0">À bientôt,<br>L’association Pour (F) la vie</p>
</td></tr>
<tr><td><img src="{$site}/email/colline.png" width="600" alt="" style="display:block;width:100%;height:auto;border:0"></td></tr>
<tr><td class="marge" align="center" bgcolor="#b6c84e" style="padding:8px 44px 28px;background-color:#b6c84e;font-family:ABeeZee,Arial,sans-serif;font-size:16px;line-height:2;color:#3b1f2e">
<a href="{$site}/" style="{$lien}">Notre site</a> &nbsp;
<a href="https://www.facebook.com/groups/851699191265003?locale=fr_FR" style="{$lien}">Groupe&nbsp;Facebook</a> &nbsp;
<a href="https://www.instagram.com/pourf_lavie" style="{$lien}">Instagram</a><br>
<a href="mailto:{$contact}" style="{$lien}">{$contact}</a>
</td></tr>
</table>
<!--[if mso]></td></tr></table><![endif]-->
</td></tr></table>
</body>
</html>
HTML;
}
