<?php

namespace App\Services;

use App\Services\ConfigurationService;

class NotificationService
{
    protected $configService;

    public function __construct()
    {
        $this->configService = new ConfigurationService();
    }

    public function sendEmail($to, $subject, $message)
    {
        if (empty($to)) {
            return false;
        }

        $smtpConfig = $this->configService->getEmailConfigForCodeIgniter();
        $email = \Config\Services::email();
        $email->initialize($smtpConfig);
        
        $email->setFrom($smtpConfig['fromEmail'], $smtpConfig['fromName']);
        $email->setTo($to);
        $email->setSubject($subject);
        $email->setMessage($message);
        
        return $email->send();
    }

    public function sendSMS($phone, $message)
    {
        $smsConfig = $this->configService->getSMSConfigForSending();
        if (empty($phone) || empty($smsConfig['api_key']) || empty($smsConfig['sender_id'])) {
            return false;
        }
        
        $url = 'https://api.textlocal.in/send/';
        $data = [
            'apikey' => $smsConfig['api_key'],
            'numbers' => $phone,
            'sender' => $smsConfig['sender_id'],
            'message' => $message
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }

    public function sendWhatsApp($phone, $message)
    {
        $whatsappConfig = $this->configService->getWhatsAppConfigForSending();
        if (empty($phone) || empty($whatsappConfig['account_sid']) || empty($whatsappConfig['auth_token']) || empty($whatsappConfig['from_number'])) {
            return false;
        }
        
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$whatsappConfig['account_sid']}/Messages.json";
        
        $data = [
            'From' => "whatsapp:{$whatsappConfig['from_number']}",
            'To' => "whatsapp:{$phone}",
            'Body' => $message
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, "{$whatsappConfig['account_sid']}:{$whatsappConfig['auth_token']}");
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }

    public function sendMultiChannelNotification($email, $phone, $subject, $message)
    {
        $results = [];
        
        // Email
        if (!empty($email)) {
            $results['email'] = $this->sendEmail($email, $subject, $message);
        }
        
        // SMS
        if (!empty($phone)) {
            $results['sms'] = $this->sendSMS($phone, $message);
        }
        
        // WhatsApp
        if (!empty($phone)) {
            $results['whatsapp'] = $this->sendWhatsApp($phone, $message);
        }
        
        return $results;
    }
}



















