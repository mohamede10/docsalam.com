<?php
require_once "../config/db.php";
require_once "../vendor/autoload.php";
require_once "../vendor/setasign/fpdf/fpdf.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Imports corrects pour la version 4 du QR code
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Données principales ---
    $rendezvous_id = (int)($_POST['rendezvous_id'] ?? 0);
    $patient_id    = (int)($_POST['patient_id'] ?? 0);
    $patient_email = trim($_POST['patient_email'] ?? '');
    $medecin_id    = $_SESSION['user_id'] ?? 0;
    $patient_name  = trim($_POST['nom_patient'] ?? 'Patient inconnu');

    // 🔍 Recharge email si vide
    if (empty($patient_email) && $patient_id > 0) {
        $st = $pdo->prepare("SELECT email FROM users WHERE id = ?");
        $st->execute([$patient_id]);
        $patient_email = (string)($st->fetchColumn() ?? '');
    }

    // --- Données médicales ---
    $antecedents     = trim($_POST['antecedents'] ?? '');
    $temperature     = trim($_POST['temperature'] ?? '');
    $tension         = trim($_POST['tension'] ?? '');
    $poids           = trim($_POST['poids'] ?? '');
    $taille          = trim($_POST['taille'] ?? '');
    $examen          = trim($_POST['examen'] ?? '');
    $diagnostic      = trim($_POST['diagnostic'] ?? '');
    $recommandations = trim($_POST['recommandations'] ?? '');

    // --- Ordonnance ---
    $ordonnanceArray = [];
    if (!empty($_POST['medicament'])) {
        foreach ($_POST['medicament'] as $i => $medicament) {
            $medicament = trim($medicament);
            if ($medicament !== '') {
                $ordonnanceArray[] = [
                    'medicament' => htmlspecialchars($medicament),
                    'posologie'  => htmlspecialchars($_POST['posologie'][$i] ?? ''),
                    'duree'      => htmlspecialchars($_POST['duree'][$i] ?? '')
                ];
            }
        }
    }
    $ordonnanceJSON = json_encode($ordonnanceArray, JSON_UNESCAPED_UNICODE);

    // --- 1️⃣ Enregistrement en base ---
    $stmt = $pdo->prepare("
        INSERT INTO consultations 
        (rendezvous_id, patient_id, medecin_id, antecedents, temperature, tension, poids, taille, examen, diagnostic, recommandations, ordonnance)
        VALUES (:rendezvous_id, :patient_id, :medecin_id, :antecedents, :temperature, :tension, :poids, :taille, :examen, :diagnostic, :recommandations, :ordonnance)
    ");
    $stmt->execute([
        ':rendezvous_id'   => $rendezvous_id,
        ':patient_id'      => $patient_id,
        ':medecin_id'      => $medecin_id,
        ':antecedents'     => $antecedents,
        ':temperature'     => $temperature,
        ':tension'         => $tension,
        ':poids'           => $poids,
        ':taille'          => $taille,
        ':examen'          => $examen,
        ':diagnostic'      => $diagnostic,
        ':recommandations' => $recommandations,
        ':ordonnance'      => $ordonnanceJSON
    ]);

    // --- 2️⃣ Génération du QR CODE ---
    $baseURL = "https://docsalam.com/patient_dossier.php?id=$patient_id"; // à adapter selon ton domaine

    if (!is_dir("../docs")) mkdir("../docs", 0775, true);
    if (!is_dir("../docs/qrcodes")) mkdir("../docs/qrcodes", 0775, true);
    $qr = new QrCode($baseURL);
    $qr->setSize(200);
    $qr->setMargin(10);
    $qr->setEncoding(new Encoding('UTF-8'));
    $qr->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());

    $writer = new PngWriter();
    $qrFile = "../docs/qrcodes/patient_{$patient_id}.png";
    $writer->write($qr)->saveToFile($qrFile);

    // --- 3️⃣ Création du PDF ---
    class PDF_Consultation extends FPDF {
        function Header() {
            if (file_exists('../assets/logo_docsalam.png')) {
                $this->Image('../assets/logo_docsalam.png', 10, 6, 25);
            }
            $this->SetFont('Arial','B',16);
            $this->Cell(0,10,'DocSalam - Rapport de Consultation',0,1,'C');
            $this->SetFont('Arial','I',10);
            $this->Cell(0,8,'Plateforme de Téléconsultation Médicale',0,1,'C');
            $this->Line(10, 35, 200, 35);
            $this->Ln(10);
        }
        function Footer() {
            $this->SetY(-20);
            $this->SetFont('Arial','I',9);
            $this->Cell(0,10,utf8_decode('© '.date('Y').' DocSalam - Confidentiel - Contact: cantact@docsalam.com'),0,0,'C');
        }
        function SectionTitle($title) {
            $this->SetFont('Arial','B',13);
            $this->SetTextColor(0,102,0);
            $this->Cell(0,10,utf8_decode($title),0,1,'L');
            $this->SetTextColor(0);
        }
    }

    $pdf = new PDF_Consultation();
    $pdf->AddPage();
    $pdf->SetFont('Arial','',12);

    // Informations du patient
    $pdf->SectionTitle("🧍 Informations du patient");
    $pdf->MultiCell(0,8,utf8_decode("Nom : $patient_name"));
    $pdf->MultiCell(0,8,utf8_decode("Email : $patient_email"));
    $pdf->MultiCell(0,8,utf8_decode("Date du rendez-vous : ".date('d/m/Y H:i')));
    $pdf->Ln(5);

    // Antécédents
    $pdf->SectionTitle(" Antécédents médicaux");
    $pdf->MultiCell(0,8,utf8_decode($antecedents ?: 'Non précisé'));

    // Signes vitaux
    $pdf->SectionTitle(" Signes vitaux");
    $pdf->MultiCell(0,8,utf8_decode("Température : $temperature °C | Tension : $tension mmHg | Poids : $poids kg | Taille : $taille cm"));

    // Examen
    $pdf->SectionTitle(" Examen clinique");
    $pdf->MultiCell(0,8,utf8_decode($examen ?: 'Non précisé'));

    // Diagnostic
    $pdf->SectionTitle(" Diagnostic");
    $pdf->MultiCell(0,8,utf8_decode($diagnostic ?: 'Non précisé'));

    // Recommandations
    $pdf->SectionTitle(" Recommandations");
    $pdf->MultiCell(0,8,utf8_decode($recommandations ?: 'Aucune recommandation.'));

    // Ordonnance
    $pdf->SectionTitle(" Ordonnance médicale");
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(70,8,'Médicament',1,0,'C');
    $pdf->Cell(60,8,'Posologie',1,0,'C');
    $pdf->Cell(50,8,'Durée',1,1,'C');
    $pdf->SetFont('Arial','',12);
    if (!empty($ordonnanceArray)) {
        foreach ($ordonnanceArray as $ord) {
            $pdf->Cell(70,8,utf8_decode($ord['medicament']),1,0);
            $pdf->Cell(60,8,utf8_decode($ord['posologie']),1,0);
            $pdf->Cell(50,8,utf8_decode($ord['duree']),1,1);
        }
    } else {
        $pdf->Cell(0,8,utf8_decode("Aucune prescription."),1,1);
    }

    // QR Code
    if (file_exists($qrFile)) {
        $pdf->Ln(10);
        $pdf->SetFont('Arial','I',10);
        $pdf->Cell(0,8,utf8_decode("Scannez le QR code pour consulter le dossier médical en ligne :"),0,1);
        $pdf->Image($qrFile, 160, $pdf->GetY(), 35, 35);
    }

    $filePath = "../docs/consultation_{$patient_id}_" . time() . ".pdf";
    $pdf->Output('F', $filePath);

    // --- 4️⃣ Envoi Email ---
    if (filter_var($patient_email, FILTER_VALIDATE_EMAIL)) {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mohamedkc237@gmail.com';      
            $mail->Password   = 'mkbh ywvn fmuu iysl'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('noreply@docsalam.com', 'DocSalam');
            $mail->addAddress($patient_email, $patient_name);

            $mail->isHTML(true);
            $mail->Subject = '🩺 Votre rapport de consultation - DocSalam';
            $mail->Body = '
            <html><body style="font-family:Arial,sans-serif;background:#f5f9f6;padding:20px;">
              <div style="max-width:600px;margin:auto;background:white;border-radius:12px;padding:25px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <h2 style="color:#198754;text-align:center;">Rapport de Consultation - DocSalam</h2>
                <p>Bonjour <strong>'.htmlspecialchars($patient_name).'</strong>,</p>
                <p>Votre consultation du <strong>'.date('d/m/Y').'</strong> est maintenant terminée.</p>
                <p><strong>Diagnostic :</strong> <em>'.htmlspecialchars($diagnostic).'</em></p>
                <p>Vous trouverez en pièce jointe votre rapport médical complet au format PDF.</p>
                <p style="text-align:center;margin:20px 0;">
                  <a href="'.htmlspecialchars($baseURL).'" style="background-color:#198754;color:white;padding:10px 18px;border-radius:6px;text-decoration:none;font-weight:bold;">
                     Voir mon dossier médical
                  </a>
                </p>
                <p>Merci pour votre confiance,<br>L\'équipe DocSalam.</p>
                <hr>
                <p style="text-align:center;color:#777;font-size:12px;">© '.date('Y').' DocSalam | info@docsalam.com</p>
              </div>
            </body></html>';

            $mail->addAttachment($filePath, 'Rapport_Consultation.pdf');
            $mail->send();

            echo "<div class='alert alert-success mt-3'>✅ Consultation enregistrée et email envoyé à <b>".htmlspecialchars($patient_email)."</b>.</div>";

        } catch (Exception $e) {
            echo "<div class='alert alert-warning mt-3'>⚠️ Email non envoyé. Erreur : ".htmlspecialchars($mail->ErrorInfo)."</div>";
        }
    } else {
        echo "<div class='alert alert-info mt-3'>✅ Consultation enregistrée, mais aucune adresse email valide n’a été fournie.</div>";
    }

    echo "<div class='mt-3'><a class='btn btn-outline-primary' href='".htmlspecialchars($filePath)."' target='_blank'> Ouvrir le fichier PDF</a></div>";
}
?>
