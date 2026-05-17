<?php

class JWT {
    public static function encode($payload) {
        $config = require __DIR__ . "/../../config/config.php";
        $secret = $config["app"]["secret"];

        $header = [
            "alg" => "HS256",
            "typ" => "JWT"
        ];

        $base64Header = self::base64UrlEncode(json_encode($header));
        $base64Payload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac(
            "sha256",
            $base64Header . "." . $base64Payload,
            $secret,
            true
        );

        $base64Signature = self::base64UrlEncode($signature);

        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }

    public static function decode($token) {
        $config = require __DIR__ . "/../../config/config.php";
        $secret = $config["app"]["secret"];

        $parts = explode(".", $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$base64Header, $base64Payload, $base64Signature] = $parts;

        $signature = self::base64UrlDecode($base64Signature);

        $validSignature = hash_hmac(
            "sha256",
            $base64Header . "." . $base64Payload,
            $secret,
            true
        );

        if (!hash_equals($validSignature, $signature)) {
            return null;
        }

        $payload = json_decode(self::base64UrlDecode($base64Payload), true);

        if (!$payload) {
            return null;
        }

        if (isset($payload["exp"]) && time() > $payload["exp"]) {
            return null;
        }

        return $payload;
    }

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }

    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, "-_", "+/"));
    }
}

?>