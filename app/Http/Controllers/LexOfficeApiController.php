<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LexOfficeApiController extends Controller
{
     
    public function payment_api()  {
        

         $url = 'http=>//185.176.42.120/api/webhook-redirectToNewServer';

        $headers = array(
            'Content-Type=> application/json',
        );
        $data = [
                "id"=> null,
                "organizationId"=> null,
                "createdDate"=> null,
                "updatedDate"=> null,
                "version"=> null,
                "archived"=> false,
                "voucherStatus"=> null,
                "voucherNumber"=> null,
                "voucherDate"=> "2023-07-01T00=>00=>00.000+02=>00",
                "dueDate"=> null,
                "address"=>[
                    "contactId"=> null,
                    "name"=> "Bike & Ride GmbH & Co. KG",
                    "supplement"=> "Gebäude 10",
                    "street"=> "Musterstraße 42",
                    "city"=> "Freiburg",
                    "zip"=> "79112",
                    "countryCode"=> "DE"
                ],
                "lineItems"=> [
                    [
                    "id"=> null,
                    "type"=> "custom",
                    "name"=> "Abus Kabelschloss Primo 590 ",
                    "description"=> "· 9,5 mm starkes, smoke-mattes Spiralkabel mit integrierter Halterlösung zur Befestigung am Sattelklemmbolzen · bewährter Qualitäts-Schließzylinder mit praktischem Wendeschlüssel · KabelØ=> 9,5 mm, Länge=> 150 cm",
                    "quantity"=> 2,
                    "unitName"=> "Stück",
                    "unitPrice"=> [
                        "currency"=> "EUR",
                        "netAmount"=> 13.4,
                        "grossAmount"=> 15.95,
                        "taxRatePercentage"=> 19
                    ],
                    "discountPercentage"=> 50,
                    "lineItemAmount"=> 13.4
                    ],
                    [
                    "id"=> null,
                    "type"=> "custom",
                    "name"=> "Aufwändige Montage",
                    "description"=> "Aufwand für arbeitsintensive Montagetätigkeit",
                    "quantity"=> 1,
                    "unitName"=> "Stunde",
                    "unitPrice"=>[
                        "currency"=> "EUR",
                        "netAmount"=> 8.32,
                        "grossAmount"=> 8.90,
                        "taxRatePercentage"=> 7
                    ],
                    "discountPercentage"=> 0,
                    "lineItemAmount"=> 8.32
                    ],
                    [
                    "id"=> null,
                    "type"=> "custom",
                    "name"=> "Energieriegel Testpaket",
                    "description"=> null,
                    "quantity"=> 1,
                    "unitName"=> "Stück",
                    "unitPrice"=> [
                        "currency"=> "EUR",
                        "netAmount"=> 5,
                        "grossAmount"=> 5,
                        "taxRatePercentage"=> 0
                    ],
                    "discountPercentage"=> 0,
                    "lineItemAmount"=> 5
                    ],
                    [
                    "type"=> "text",
                    "name"=> "Strukturieren Sie Ihre Belege durch Text-Elemente.",
                    "description"=> "Das hilft beim Verständnis"
                    ]
                ],
                "totalPrice"=> [
                    "currency"=> "EUR",
                    "totalNetAmount"=> 26.72,
                    "totalGrossAmount"=> 29.85,
                    "taxRatePercentage"=> null,
                    "totalTaxAmount"=> 3.13,
                    "totalDiscountAbsolute"=> null,
                    "totalDiscountPercentage"=> null
                ],
                "taxAmounts"=> [
                    [
                    "taxRatePercentage"=> 0,
                    "taxAmount"=> 0,
                    "amount"=> 5
                    ],
                    [
                    "taxRatePercentage"=> 7,
                    "taxAmount"=> 0.58,
                    "amount"=> 8.9
                    ],
                    [
                    "taxRatePercentage"=> 19,
                    "taxAmount"=> 2.55,
                    "amount"=> 15.95
                    ]
                ],
                "taxConditions"=> [
                    "taxType"=> "net",
                    "taxTypeNote"=> null
                ],
                "paymentConditions"=> [
                    "paymentTermLabel"=> "10 Tage - 3 %, 30 Tage netto",
                    "paymentTermDuration"=> 30,
                    "paymentDiscountConditions"=> [
                    "discountPercentage"=> 3,
                    "discountRange"=> 10	
                    ]
                ],
                "shippingConditions"=> [
                    "shippingDate"=> "2023-07-03T00=>00=>00.000+02=>00",
                    "shippingEndDate"=> null,
                    "shippingType"=> "delivery"
                ],
                "title"=> "Rechnung",
                "introduction"=> "Ihre bestellten Positionen stellen wir Ihnen hiermit in Rechnung",
                "remark"=> "Vielen Dank für Ihren Einkauf"
        ];
       
       

        $encodedData = json_encode($data);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        // Disabling SSL Certificate support temporarly
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);        
        curl_setopt($curl, CURLOPT_POSTFIELDS, $encodedData);
        $response1 = curl_exec($curl);
        curl_close($curl);

        dd($request);
        
    }
}
