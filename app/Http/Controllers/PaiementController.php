<?php

namespace App\Http\Controllers;

use App\Models\Habitant;
use App\Helpers\CinetPay;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    //


    public function index()
    {
        return view('payer.smspayer');
    }

    public function paiement()
    {
        $data = session('habitant');
        if (!$data) {
            return redirect()->route('habitants.create')->with('error', 'Aucun habitant trouvé. Veuillez créer un habitant avant de procéder au paiement.');
        }
        return view('CinetPay.paiement', [
            'habitant' => $data,
            'amount' => 300, // Montant fixe pour le paiement
        ]);
    }

    

    public function payer(Request $request)
    {
        $habitant = session('habitant');
        //dd($habitant);
        if (!$habitant) {
            return redirect()->route('habitants.create')->with('error', 'Aucun habitant trouvé. Veuillez créer un habitant avant de procéder au paiement.');
        }
        $customer_name = $habitant['nomHabitant'];
        $customer_firstname = $habitant['prenomHabitant'];
        $description = "Paiement pour le certificat de domicile de " . $customer_name . " " . $customer_firstname;
        $amount ="300";
        $currency = "XOF";
        
        //transaction id
        $id_transaction = date("YmdHis"); // or $id_transaction = Cinetpay::generateTransId()
        
        session(['id_transaction' => $id_transaction]); 
        //Veuillez entrer votre apiKey
        $apikey = config('app.api_key');
        //Veuillez entrer votre siteId
        $site_id = config('app.site_id');

        //notify url
        $notify_url = "http://mondomaine.com/notify/";
        //return url
        $return_url = "http://mondomaine.com/notify/";
        $channels = "ALL";
        
        
        $paymentData = array(
            "transaction_id"=> $id_transaction,
            "amount"=> $amount,
            "currency"=> $currency,
            "customer_surname"=> $customer_firstname,
            "customer_name"=> $customer_name,
            "description"=> $description,
            "notify_url" => $notify_url,
            "return_url" => $return_url,
            "channels" => $channels,
            "metadata" => "Joe", // utiliser cette variable pour recevoir des informations personnalisés.
            "alternative_currency" => "XOF",//Valeur de la transaction dans une devise alternative
            //pour afficher le paiement par carte de credit
            "customer_email" => $habitant['email'], //l'email du client
            "customer_phone_number" => $habitant['telephone'], //Le numéro de téléphone du client
            "customer_address" => "BP 0024", //l'adresse du client
            "customer_city" => "Dakar", // ville du client
            "customer_country" => "SN",//Le pays du client, la valeur à envoyer est le code ISO du pays (code à deux chiffre) ex : CI, BF, US, CA, FR
            "customer_state" => "SN", //L’état dans de la quel se trouve le client. Cette valeur est obligatoire si le client se trouve au États Unis d’Amérique (US) ou au Canada (CA)
            "customer_zip_code" => "221" //Le code postal du client
        );
        // enregistrer la transaction dans votre base de donnée
        /*  $commande->create(); */
        
        $CinetPay = new CinetPay($site_id, $apikey);
        $result = $CinetPay->generatePaymentLink($paymentData);
        $url = $result["data"]["payment_url"];

        return redirect ($url);    

    }
}
