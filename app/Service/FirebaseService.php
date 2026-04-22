<?php

namespace App\Service;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FirebaseService
{
    protected static function getMessaging()
    {
        try {
            $serviceAccount = Storage::path('firebase-auth.json');
            if (!file_exists($serviceAccount)) {
                throw new \Exception('Firebase service account file not found at: ' . $serviceAccount);
            }

            return (new Factory)
                ->withServiceAccount($serviceAccount)
                ->createMessaging();
        } catch (\Exception $e) {
            Log::error('Firebase initialization failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }


    public static function sendMessage(string $title, string $body, array $data = [], ?string $topic = null)
    {
        try {
            if (!$topic) {
                Log::warning('Topic parameter is required for sendMessage');
                return false;
            }

            $messaging = self::getMessaging();

            $message = CloudMessage::new()
                ->withNotification(Notification::create($title, $body))
                ->withData($data)
                ->withTarget('topic', $topic);

            $status = $messaging->send($message);



            return $status;
        } catch (\Exception $e) {
            Log::error('Failed to send message to topic', [
                'error' => $e->getMessage(),
                'topic' => $topic ?? 'null'
            ]);
            return false;
        }
    }

    public static function sendMessageWithToken(?string $token, string $title, string $body, array $data = [])
    {
        try {
            if (!$token) {
                Log::warning('FCM token is required');
                return false;
            }

            $messaging = self::getMessaging();

            $message = CloudMessage::withTarget('token', $token)
                ->withNotification(Notification::create($title, $body))
                ->withData($data);

            $status = $messaging->send($message);

            return $status;
        } catch (\Exception $e) {
            Log::error('Failed to send message to token', [
                'error' => $e->getMessage(),
                'token' => substr($token ?? '', 0, 20) . '...'
            ]);
            return false;
        }
    }

    public static function sendMessageNewOrder(?string $token, string $title, string $body, string $link, array $data = [])
    {
        try {
            if (!$token) {
                Log::warning('FCM token is required for order notification');
                return false;
            }

            if (!$link) {
                Log::warning('Click action link is required for order notification');
                return false;
            }

            $messaging = self::getMessaging();

            // Add click_action to data
            $data['click_action'] = $link;

            $message = CloudMessage::withTarget('token', $token)
                ->withNotification(Notification::create($title, $body))
                ->withData($data);

            $status = $messaging->send($message);
            return $status;
        } catch (\Exception $e) {
            Log::error('Failed to send order notification', [
                'error' => $e->getMessage(),
                'token' => substr($token ?? '', 0, 20) . '...',
                'link' => $link ?? 'null'
            ]);
            return false;
        }
    }


    public static function sendMessageToMultipleTokens(array $tokens, string $title, string $body, array $data = [])
    {
        $results = [];

        foreach ($tokens as $token) {
            $results[$token] = self::sendMessageWithToken($token, $title, $body, $data);
        }


        return $results;
    }
}
