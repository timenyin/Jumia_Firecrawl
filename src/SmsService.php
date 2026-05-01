<?php

class SmsService {
    /**
     * Placeholder for sent.dm integration
     */
    public static function sendAlert($phone, $message) {
        // This is where you would call the sent.dm API
        // For now, we log the intent
        error_log("SMS Alert to $phone: $message");
        return true;
    }

    public static function sendPriceDropAlert($phone, $productName, $newPrice) {
        $message = "Fireflow Alert: The price for '$productName' has dropped to $newPrice! Check it now.";
        return self::sendAlert($phone, $message);
    }
}
