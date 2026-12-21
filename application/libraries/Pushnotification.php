<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pushnotification
{
    private $service_account_file = 'config/medimine-task-management-alert-firebase-adminsdk-fbsvc-c1089b70e1.json';

    public function send($device_token, array $notification, $action = '')
    {
        $credentials = $this->credentials();
        $access_token = $this->access_token($credentials);
        $project_id = $credentials['project_id'];

        $data = array(
            'title'         => (string) ($notification['title'] ?? 'New task'),
            'body'          => (string) ($notification['body'] ?? ''),
            'assigner_name' => (string) ($notification['assigner_name'] ?? ''),
            'assigner_role' => (string) ($notification['assigner_role'] ?? ''),
            'role_name'     => (string) ($notification['role_name'] ?? ($notification['assigner_role'] ?? '')),
            'task_id'       => (string) ($notification['task_id'] ?? '')
        );

        if ($action !== '') {
            $data['action'] = (string) $action;
        }

        $payload = array(
            'message' => array(
                'token' => (string) $device_token,
                'data'  => $data,
                'android' => array(
                    'priority' => 'HIGH'
                )
            )
        );

        $ch = curl_init('https://fcm.googleapis.com/v1/projects/' . rawurlencode($project_id) . '/messages:send');
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $access_token,
                'Content-Type: application/json'
            ),
            CURLOPT_POSTFIELDS => json_encode($payload)
        ));
        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || $status < 200 || $status >= 300) {
            throw new RuntimeException('FCM request failed (' . $status . '): ' . ($error ?: $response));
        }

        return json_decode($response, true);
    }

    private function credentials()
    {
        $path = APPPATH . $this->service_account_file;
        if (!is_readable($path)) {
            throw new RuntimeException('Firebase service account file is missing.');
        }
        $credentials = json_decode(file_get_contents($path), true);
        if (!is_array($credentials) || empty($credentials['project_id']) || empty($credentials['client_email']) || empty($credentials['private_key']) || empty($credentials['token_uri'])) {
            throw new RuntimeException('Firebase service account file is invalid.');
        }
        return $credentials;
    }

    private function access_token(array $credentials)
    {
        $header = $this->base64url(json_encode(array('alg' => 'RS256', 'typ' => 'JWT')));
        $claims = $this->base64url(json_encode(array(
            'iss' => $credentials['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => $credentials['token_uri'],
            'iat' => time(),
            'exp' => time() + 3600
        )));
        $signing_input = $header . '.' . $claims;
        if (!openssl_sign($signing_input, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Unable to sign Firebase access token.');
        }

        $ch = curl_init($credentials['token_uri']);
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
            CURLOPT_POSTFIELDS => http_build_query(array(
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $signing_input . '.' . $this->base64url($signature)
            ))
        ));
        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $result = json_decode((string) $response, true);
        if ($response === false || $status < 200 || $status >= 300 || empty($result['access_token'])) {
            throw new RuntimeException('Firebase authentication failed (' . $status . '): ' . ($error ?: $response));
        }
        return $result['access_token'];
    }

    private function base64url($value)
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}