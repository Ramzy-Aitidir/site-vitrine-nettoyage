# Site vitrine — entreprise de nettoyage

Site vitrine d'une page pour une entreprise de nettoyage, construit autour d'un seul
objectif : faire remplir le formulaire de demande de devis.

Réalisé pour un client réel (société de nettoyage bordelaise) : client trouvé
moi-même, acompte encaissé. La mise en ligne chez le client est en attente : en
attendant, le site est présenté ici en version de démonstration, où le nom, les
coordonnées, le SIRET, le logo et les photos ont été remplacés par des éléments
fictifs.

**Démo en ligne :** https://ramzy-aitidir.github.io/site-vitrine-nettoyage/

## Ce que fait le site

- Page unique : prestations, méthode en 3 étapes, zone d'intervention, FAQ, contact.
- Formulaire de devis avec validation côté client : téléphone **ou** e-mail obligatoire,
  code postal à 5 chiffres, message d'au moins 10 caractères.
- Génération d'une référence de demande (`DEV-AAMMJJ-XXXX`) et écran de récapitulatif
  après envoi.
- Champ piège (honeypot) contre les robots spammeurs.
- Mention RGPD, information Bloctel sur le démarchage téléphonique, pages mentions
  légales et politique de confidentialité.
- Carte des communes desservies dessinée en SVG, sans dépendance externe.
- Affichage adapté au mobile, avec une barre d'action fixe en bas d'écran.

## Technique

- HTML, CSS et JavaScript, sans framework ni dépendance.
- Toutes les informations de l'entreprise sont regroupées dans un objet `CONFIG`
  en haut du script : un seul endroit à modifier pour réutiliser le site.
- Les prestations sont décrites dans un tableau `SERVICES` et les cartes sont
  générées à partir de lui, donc en ajouter une ne demande aucun HTML.
- Si une information de `CONFIG` est vide, la ligne correspondante disparaît
  automatiquement du bloc contact.
- Envoi du formulaire : `fetch` vers un script PHP sur l'hébergement, avec une
  variante pour les formulaires Netlify, détectée automatiquement.
- Sur GitHub Pages, le formulaire passe en mode démo : rien n'est envoyé, et l'écran
  de confirmation l'indique.

## Lancer le site

Ouvrir `index.html` dans un navigateur. En local comme sur la démo en ligne, le
formulaire n'envoie rien et l'écran de confirmation s'affiche pour permettre les tests.

## Structure

```
index.html              page principale
mentions-legales.html   mentions légales (valeurs fictives)
confidentialite.html    politique de confidentialité
```

## À faire pour réutiliser

1. Remplir l'objet `CONFIG` dans `index.html`.
2. Remplacer le logo dessiné en SVG et les illustrations de la galerie par le logo
   et les photos de l'entreprise.
3. Mettre en place le script de réception du formulaire, ou basculer sur un service
   de formulaire hébergé.
 réception du formulaire, ou basculer sur un service
   de formulaire hébergé.
