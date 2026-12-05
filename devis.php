<?php
/* =========================================================
   Réception des demandes de devis — version de démonstration
   À déposer à côté de index.html sur un hébergement PHP (OVH).
   Les adresses ci-dessous sont fictives.
   Dans index.html, mettre :  formEndpoint: "devis.php"
   ========================================================= */

// --- À COMPLÉTER ---------------------------------------------------------
$DESTINATAIRE = "contact@exemple.fr";   // e-mail qui reçoit les demandes
$EXPEDITEUR   = "site@exemple.fr";      // adresse d'envoi SUR LE DOMAINE DU SITE
$NOM_SITE     = "Nom de l'entreprise";
$JOURNAL      = __DIR__ . "/../demandes.log"; // HORS du dossier public : dans www/, n'importe qui pourrait lire le journal. "" pour ne rien journaliser
// -------------------------------------------------------------------------

header("Content-Type: application/json; charset=utf-8");

function stop($code, $msg) {
    http_response_code($code);
    echo json_encode(["ok" => false, "error" => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") stop(405, "Méthode non autorisée.");
if ($DESTINATAIRE === "" || $EXPEDITEUR === "") stop(500, "Destinataire non configuré.");

$brut = file_get_contents("php://input");
if ($brut === false || strlen($brut) > 20000) stop(400, "Requête invalide.");

$d = json_decode($brut, true);
if (!is_array($d)) {
    parse_str($brut, $d);                 // repli si le formulaire est envoyé en urlencoded
    if (!is_array($d) || !$d) stop(400, "Requête invalide.");
}

// Piège à robots : champ invisible rempli = spam, on répond OK sans rien envoyer.
if (trim((string)($d["website"] ?? "")) !== "") {
    echo json_encode(["ok" => true], JSON_UNESCAPED_UNICODE);
    exit;
}

// Nettoyage : une valeur sur une seule ligne, sans caractère de contrôle.
function propre($v, $max = 500) {
    $v = is_array($v) ? implode(", ", $v) : (string)$v;
    $v = preg_replace('/[\x00-\x1F\x7F]+/u', " ", $v);
    $v = trim(preg_replace('/\s+/u', " ", $v));
    return mb_substr($v, 0, $max);
}

$nom   = propre($d["nom"] ?? "", 120);
$tel   = propre($d["telephone"] ?? "", 30);
$email = propre($d["email"] ?? "", 150);
$ref   = propre($d["reference"] ?? "", 30);

if ($nom === "") stop(422, "Nom manquant.");
if ($tel === "" && $email === "") stop(422, "Téléphone ou e-mail requis.");
if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) stop(422, "E-mail invalide.");
if ($ref === "") $ref = "DEV-" . date("ymd") . "-" . random_int(1000, 9999);

$champs = [
    "Référence"   => $ref,
    "Demande"     => propre($d["type"] ?? ""),
    "Nom"         => $nom,
    "Société"     => propre($d["societe"] ?? "", 120),
    "Téléphone"   => $tel,
    "E-mail"      => $email,
    "Prestation"  => propre($d["prestation"] ?? ""),
    "Surface"     => propre($d["surface"] ?? ""),
    "Fréquence"   => propre($d["frequence"] ?? ""),
    "Options"     => propre($d["options"] ?? ""),
    "Estimation"  => propre($d["estimation"] ?? ""),
    "Date voulue" => propre($d["date"] ?? ""),
    "Créneau"     => propre($d["creneau"] ?? ""),
    "Adresse"     => propre($d["adresse"] ?? "", 300),
    "Précisions"  => propre($d["message"] ?? "", 2000),
];

$corps = "Nouvelle demande de devis reçue depuis le site.\n\n";
foreach ($champs as $k => $v) {
    if ($v !== "") $corps .= str_pad($k, 13) . ": " . $v . "\n";
}
$corps .= "\nReçue le " . date("d/m/Y à H:i") . ".\n";
if ($email !== "") $corps .= "Répondre directement à cet e-mail pour écrire au client.\n";

$sujet   = "Demande de devis " . $ref . " — " . $nom;
$entetes = [
    "From: " . $NOM_SITE . " <" . $EXPEDITEUR . ">",
    "Reply-To: " . ($email !== "" ? $nom . " <" . $email . ">" : $EXPEDITEUR),
    "Content-Type: text/plain; charset=UTF-8",
    "MIME-Version: 1.0",
    "X-Mailer: PHP/" . phpversion(),
];

$envoye = mail(
    $DESTINATAIRE,
    "=?UTF-8?B?" . base64_encode($sujet) . "?=",
    $corps,
    implode("\r\n", $entetes),
    "-f" . $EXPEDITEUR
);

if ($JOURNAL !== "") {
    $ligne = date("c") . "\t" . ($envoye ? "OK" : "ECHEC") . "\t" . $ref . "\t" . $nom . "\t" . $tel . "\t" . $email . "\n";
    @file_put_contents($JOURNAL, $ligne, FILE_APPEND | LOCK_EX);
}

if (!$envoye) stop(500, "L'envoi du message a échoué.");

echo json_encode(["ok" => true, "reference" => $ref], JSON_UNESCAPED_UNICODE);
