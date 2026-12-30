// Validation commune aux formulaires. Les messages sont dans les attributs
// data-vide (champ obligatoire non rempli) et data-invalide (saisie incorrecte).
type Champ = HTMLInputElement | HTMLTextAreaElement | HTMLFieldSetElement;

/** Prépare le formulaire et renvoie une fonction qui contrôle tout et place le focus sur la première erreur. */
export function validation(formulaire: HTMLFormElement) {
  const champs = [...formulaire.querySelectorAll<Champ>('[data-vide], [data-invalide]')];
  formulaire.noValidate = true;

  const probleme = (c: Champ) => {
    if (c instanceof HTMLFieldSetElement) return c.querySelector(':checked') ? '' : c.dataset.vide!;
    if (c.disabled) return '';
    if (c.type === 'checkbox' ? !(c as HTMLInputElement).checked : !c.value.trim()) return c.dataset.vide ?? '';
    return c.validity.typeMismatch || c.validity.customError ? c.dataset.invalide ?? '' : '';
  };
  const verifier = (c: Champ) => {
    const texte = probleme(c);
    const id = `${c.id}-erreur`;
    let p = document.getElementById(id);
    if (!p && texte) {
      p = Object.assign(document.createElement('p'), { id, className: 'erreur' });
      if (c instanceof HTMLFieldSetElement) c.append(p); else (c.closest('.suffixe, .case') ?? c).after(p);
    }
    if (p) p.textContent = texte;
    if (texte) { c.setAttribute('aria-invalid', 'true'); c.setAttribute('aria-describedby', id); }
    else { c.removeAttribute('aria-invalid'); c.removeAttribute('aria-describedby'); }
    return !texte;
  };
  champs.forEach((c) => c.addEventListener('input', () => { if (c.hasAttribute('aria-invalid')) verifier(c); }));

  return () => {
    const [premier] = champs.filter((c) => !verifier(c));
    (premier instanceof HTMLFieldSetElement ? premier.querySelector('input') : premier)?.focus();
    return !premier;
  };
}
