<?php
// Kontaktformular: prüft die Anfrage und schickt sie per E-Mail an das eigene Postfach. Gespeichert wird nichts.
// Am Webspace läuft PHP 8.4.
declare(strict_types=1);

// Warnungen gehören nicht in die Antwort
ini_set('display_errors', '0');

// Empfänger und Absender. Der Absender muss zur eigenen Domain gehören, sonst scheitert die SPF-Prüfung.
const POSTFACH = 'office@vero-gmbh.at';

function antwort(int $status, string $titel, string $text): void
{
    http_response_code($status);
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $status === 200, 'meldung' => $text], JSON_UNESCAPED_UNICODE);
    } else {
        // Ohne JavaScript landet der Browser direkt hier
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="de-AT"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<meta name="robots" content="noindex"><title>' . $titel . ' | Vero GmbH</title>'
            . '<body style="font-family:sans-serif;max-width:36rem;margin:3rem auto;padding:0 1rem">'
            . '<h1>' . $titel . '</h1><p>' . $text . '</p><p><a href="./#kontakt">Zurück zur Website</a></p></body></html>';
    }
    exit;
}

function feld(string $name, int $max): string
{
    $wert = $_POST[$name] ?? '';
    return is_string($wert) ? trim(mb_substr($wert, 0, $max, 'UTF-8')) : '';
}

// Ohne Steuerzeichen, damit niemand über den Betreff weitere Mail-Header einschleust
function zeile(string $name, int $max): string
{
    return trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', feld($name, $max)));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./#kontakt', true, 303);
    exit;
}

// Das Feld ist für Menschen unsichtbar. Bots bekommen eine Erfolgsmeldung, verschickt wird nichts.
if (feld('website', 200) !== '') {
    antwort(200, 'Danke für Ihre Anfrage.', 'Wir haben Ihre Nachricht erhalten.');
}

// Unter 3 Sekunden füllt kaum ein Mensch das Formular aus. Ohne JavaScript fehlt die Angabe, dann entfällt die Prüfung.
$dauer = feld('dauer', 10);
if ($dauer !== '' && (float) $dauer < 3) {
    antwort(422, 'Das ging sehr schnell.', 'Bitte warten Sie kurz und senden Sie die Anfrage noch einmal.');
}

$als = zeile('als', 20) === 'Privatperson' ? 'Privatperson' : 'Unternehmen';
$name = trim(zeile('vorname', 80) . ' ' . zeile('nachname', 80));
$firma = $als === 'Unternehmen' ? zeile('firma', 160) : '';
$email = zeile('email', 160);
$telefon = zeile('telefon', 60);
$rueckruf = zeile('rueckruf', 5) !== '';
$nachricht = feld('nachricht', 5000);

// Dieselben Regeln wie im Formular
if (zeile('vorname', 80) === '' || zeile('nachname', 80) === '' || $nachricht === '') {
    antwort(422, 'Da fehlt noch etwas.', 'Bitte geben Sie Vorname, Nachname und Nachricht an.');
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    antwort(422, 'Da stimmt etwas nicht.', 'Bitte prüfen Sie Ihre E-Mail-Adresse.');
}
if ($rueckruf && $telefon === '') {
    antwort(422, 'Da fehlt noch etwas.', 'Für den Rückruf brauchen wir Ihre Telefonnummer.');
}
if ($email === '' && $telefon === '') {
    antwort(422, 'Da fehlt noch etwas.', 'Bitte geben Sie E-Mail oder Telefon an.');
}

if (preg_match_all('~https?://|(?<!//)www\.~i', $nachricht) > 3) {
    antwort(422, 'Zu viele Links.', 'Ihre Nachricht enthält zu viele Links, höchstens drei sind möglich.');
}

$zeilen = ["Name: $name"];
if ($firma !== '') {
    $zeilen[] = "Firma: $firma";
}
if ($email !== '') {
    $zeilen[] = "E-Mail: $email";
}
if ($telefon !== '') {
    $zeilen[] = "Telefon: $telefon";
}
$zeilen[] = "Anfrage als: $als";
$zeilen[] = 'Rückruf gewünscht: ' . ($rueckruf ? 'Ja' : 'Nein');
$text = $nachricht . "\n\n-- \n" . implode("\n", $zeilen) . "\n";
$text = preg_replace('/\r\n|\r|\n/', "\r\n", $text);

$kopf = [
    'From' => 'Website Vero GmbH <' . POSTFACH . '>',
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding' => 'base64',
];
if ($email !== '') {
    $kopf['Reply-To'] = $email;
}

$gesendet = mail(
    POSTFACH,
    mb_encode_mimeheader("Anfrage ($als): $name", 'UTF-8', 'B'),
    chunk_split(base64_encode($text), 76, "\n"),
    $kopf,
    '-f' . POSTFACH
);

if (!$gesendet) {
    antwort(500, 'Das hat leider nicht geklappt.', 'Bitte schreiben Sie uns direkt an ' . POSTFACH . '.');
}
antwort(200, 'Danke für Ihre Anfrage.', 'Wir haben Ihre Nachricht erhalten und melden uns so bald wie möglich.');
