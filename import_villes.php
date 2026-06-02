<?php
require_once "config/db.php"; // Connexion PDO

// ✅ Liste ISO Alpha-2 de tous les pays
$pays_codes = [
    "AF","AL","DZ","AD","AO","AG","AR","AM","AU","AT",
    "AZ","BS","BH","BD","BB","BY","BE","BZ","BJ","BT",
    "BO","BA","BW","BR","BN","BG","BF","BI","CV","KH",
    "CM","CA","CF","TD","CL","CN","CO","KM","CG","CD",
    "CR","CI","HR","CU","CY","CZ","DK","DJ","DM","DO",
    "EC","EG","SV","GQ","ER","EE","SZ","ET","FJ","FI",
    "FR","GA","GM","GE","DE","GH","GR","GD","GT","GN",
    "GW","GY","HT","HN","HU","IS","IN","ID","IR","IQ",
    "IE","IL","IT","JM","JP","JO","KZ","KE","KI","KR",
    "KW","KG","LA","LV","LB","LS","LR","LY","LI","LT",
    "LU","MG","MW","MY","MV","ML","MT","MH","MR","MU",
    "MX","FM","MD","MC","MN","ME","MA","MZ","MM","NA",
    "NR","NP","NL","NZ","NI","NE","NG","NO","OM","PK",
    "PW","PA","PG","PY","PE","PH","PL","PT","QA","RO",
    "RU","RW","KN","LC","VC","WS","SM","ST","SA","SN",
    "RS","SC","SL","SG","SK","SI","SB","SO","ZA","SS",
    "ES","LK","SD","SR","SE","CH","SY","TJ","TZ","TH",
    "TL","TG","TO","TT","TN","TR","TM","TV","UG","UA",
    "AE","GB","US","UY","UZ","VU","VA","VE","VN","YE",
    "ZM","ZW"
];

$total = count($pays_codes);
$current = 1;

foreach($pays_codes as $code){
    $url = "http://geodb-free-service.wirefreethought.com/v1/geo/countries/$code/cities?limit=6&sort=-population";
    $json = @file_get_contents($url);

    if($json === FALSE){
        echo "❌ Erreur API pour le pays $code<br>";
        continue;
    }

    $data = json_decode($json, true);

    if(isset($data['data'])){
        foreach($data['data'] as $city){
            $pays = $city['country'];
            $ville = $city['city'];

            // Vérifier si la ville existe déjà
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM villes WHERE pays = ? AND ville = ?");
            $stmt->execute([$pays, $ville]);
            $exists = $stmt->fetchColumn();

            if(!$exists){
                $stmt = $pdo->prepare("INSERT INTO villes (pays, ville) VALUES (?, ?)");
                $stmt->execute([$pays, $ville]);
                echo "✅ Ajouté : $ville ($pays)<br>";
            } else {
                echo "⏭️ Déjà présent : $ville ($pays)<br>";
            }
        }
    }

    echo "<strong>Progression : $current / $total pays traités</strong><br><hr>";
    $current++;

    // Petite pause pour éviter de surcharger l'API
    usleep(200000); // 0.2 sec
}

echo "<h3>🎉 Importation terminée avec succès !</h3>";
?>
