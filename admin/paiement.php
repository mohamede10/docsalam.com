<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement DocSalam</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Stripe JS -->
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background: linear-gradient(to right, #f5f7fa, #c3cfe2);
            font-family: 'Segoe UI', sans-serif;
        }
        .card-payment {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            background-color: #fff;
        }
        .btn-payment {
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: bold;
        }
        .payment-header {
            font-weight: 700;
            color: #079e46ff;
        }

        /* Options paiement */
        .payment-option {
            border: 2px solid #ddd;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 10px;
        }
        .payment-option img {
            height: 40px;
            margin-bottom: 8px;
        }
        .payment-option input { display: none; }
        .payment-option.active {
            border-color: #03842bff;
            background-color: #f0f8ff;
            box-shadow: 0 0 10px rgba(26,115,232,0.4);
        }

        /* Stripe form */
        #card-element {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 12px;
            background: #fff;
            transition: 0.3s;
        }
        #card-element.StripeElement--focus {
            border-color: #01783b;
            box-shadow: 0 0 8px rgba(1,120,59,0.4);
        }
        #card-element.StripeElement--invalid {
            border-color: #e74c3c;
        }

        /* Champs Stripe avec séparateurs */
        .card-fields {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .separator {
            width: 1px;
            background: #ccc;
            margin: 0 5px;
        }

        /* Mobile : champs en colonne */
        @media (max-width: 768px) {
            .card-fields {
                flex-direction: column;
            }
            .separator {
                width: 100%;
                height: 1px;
                margin: 5px 0;
            }
        }

         /* Options paiement */
        .payment-option {
            border: 2px solid #ddd;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 10px;
        }
        .payment-option img {
            height: 40px;
            margin-bottom: 8px;
        }
        .payment-option input { display: none; }
        .payment-option.active {
            border-color: #03842bff;
            background-color: #f0f8ff;
            box-shadow: 0 0 10px rgba(26,115,232,0.4);
        }

        /* Stripe form */
        #card-element {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 12px;
            background: #fff;
            transition: 0.3s;
        }
        #card-element.StripeElement--focus {
            border-color: #01783b;
            box-shadow: 0 0 8px rgba(1,120,59,0.4);
        }
        #card-element.StripeElement--invalid {
            border-color: #e74c3c;
        }

        #card-element {
  position: relative;
  padding-right: 40px; /* espace pour la ligne */
}

#card-element::after {
  content: "";
  position: absolute;
  right: 40%; /* milieu du champ */
  top: 5px;
  bottom: 5px;
  width: 1px;
  background: #ccc;
}


        /* Mobile : champs en colonne */
        @media (max-width: 768px) {
            .card-fields {
                flex-direction: column;
            }
            .separator {
                width: 100%;
                height: 1px;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">
            <div class="card-payment">
                <h2 class="payment-header mb-4 text-center">
                    <strong class="text-success">Doc</strong><strong class="text-primary">Salam</strong>
                </h2>

                <!-- Options paiement -->
                <div class="row text-center mb-4">
                    <div class="col-4">
                        <label class="payment-option" id="opt-stripe">
                            <input type="radio" name="paiement_method" value="stripe" checked>
                            <img src="../img/visaGreen-1000x600.png" alt="Visa">
                            <div>Via carte-VISA</div>
                        </label>
                    </div>
                    <div class="col-4">
                        <label class="payment-option" id="opt-om">
                            <input type="radio" name="paiement_method" value="om">
                            <img src="../img/Orange-Money-Logo.png" alt="Orange Money">
                            <div>Orange Money</div>
                        </label>
                    </div>
                    <div class="col-4">
                        <label class="payment-option" id="opt-mtn">
                            <input type="radio" name="paiement_method" value="mtn">
                            <img src="../img/mtn-momo-mobile-money.png" alt="MTN Momo">
                            <div>MTN Momo</div>
                        </label>
                    </div>
                </div>

                <!-- Stripe Form -->
               <!-- Stripe -->
                <div id="stripe-form">
                    <form id="payment-form">
                        <div id="card-element" class="mb-3"></div>
                        <button class="btn btn-success w-100 btn-payment" id="stripe-submit">Payer avec carte bancaire</button>
                        <div id="stripe-message" class="mt-3 text-center text-danger"></div>
                    </form>
                </div>

                <!-- Orange Money -->
                <div id="om-form" style="display:none;">
                    <form id="orange-form" method="POST" action="paiement_om.php">
                        <div class="mb-3">
                            <label class="form-label">Numéro Orange Money</label>
                            <input type="text" name="om_number" class="form-control" placeholder="Ex: 622XXXXXXX" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Montant (GNF)</label>
                            <input type="number" name="amount" class="form-control" value="10000" required>
                        </div>
                        <button class="btn w-100 btn-payment" style="background-color:orange;">Payer avec Orange Money</button>
                    </form>
                </div>

                <!-- MTN -->
                <div id="mtn-form" style="display:none;">
                    <form id="mtn-formulaire" method="POST" action="paiement_mtn.php">
                        <div class="mb-3">
                            <label class="form-label">Numéro MTN Mobile Money</label>
                            <input type="text" name="mtn_number" class="form-control" placeholder="Ex: 660XXXXXX" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Montant (GNF)</label>
                            <input type="number" name="amount" class="form-control" value="10000" required>
                        </div>
                        <button class="btn btn-warning w-100 btn-payment">Payer avec MTN Momo</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Sélection visuelle
    $(".payment-option").click(function(){
        $(".payment-option").removeClass("active");
        $(this).addClass("active");
        $(this).find("input").prop("checked", true).trigger("change");
    });

    // Toggle formulaires
    $('input[name="paiement_method"]').change(function(){
        const method = $(this).val();
        $('#stripe-form, #om-form, #mtn-form').hide();
        if(method === 'stripe') $('#stripe-form').fadeIn();
        if(method === 'om') $('#om-form').fadeIn();
        if(method === 'mtn') $('#mtn-form').fadeIn();
    });

    // Stripe
    const stripe = Stripe("VOTRE_PUBLIC_KEY_STRIPE"); 
    const elements = stripe.elements();
    const card = elements.create("card");
    card.mount("#card-element");

    const form = document.getElementById("payment-form");
    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        $('#stripe-submit').prop('disabled', true);

        const res = await fetch('paiement_stripe.php', {method: 'POST'});
        const data = await res.json();
        const clientSecret = data.client_secret;

        const {paymentIntent, error} = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {card: card}
        });

        if(error){
            $('#stripe-message').text(error.message);
            $('#stripe-submit').prop('disabled', false);
        } else {
            $('#stripe-message').removeClass('text-danger').addClass('text-success').text("Paiement réussi !");
        }
    });
});
</script>
</body>
</html>
