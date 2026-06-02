<?php
    // Update the path below to your autoload.php,
    // see https://getcomposer.org/doc/01-basic-usage.md
    require_once '/path/to/vendor/autoload.php';
    use Twilio\Rest\Client;
    $sid    = "ACa75f466a1e4e62f6bb837c0560b49af9";
    $token  = "baeaa12189a8c55908839f8c53e031d0";
    $twilio = new Client($sid, $token);
    $message = $twilio->messages
      ->create("+22461314707", // to
        array(
          "messagingServiceSid" => "MGefb16972521b4e5e8da0c75982f9091c",
          "body" => "Ahoy 👋 ceci est un test Twilio depuis PHP !"
        )
      );
print($message->sid);
?>