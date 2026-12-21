<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Investor_certificates {
    private $db;
    public function __construct($params = array()) {
        $this->db = isset($params['db']) ? $params['db'] : get_instance()->db;
    }

    public function summary($staff_id) {
        // Intentionally spans every branch belonging to this investor.
        $row = $this->db->select('COALESCE(SUM(investment_amount), 0) AS total_amount, COUNT(*) AS investment_count', false)
            ->where('staff_id', (int) $staff_id)->where('status', 'Approved')->get('entry_investment')->row_array();
        return $row ?: array('total_amount' => '0.00', 'investment_count' => 0);
    }

    public function history($staff_id, $page = 1) {
        return $this->db->select('id, version, reference, total_amount, investor_name, generated_at, fingerprint')
            ->where('staff_id', (int) $staff_id)->order_by('version', 'DESC')
            ->limit(20, (max(1, (int) $page) - 1) * 20)->get('investor_certificates')->result_array();
    }

    public function count($staff_id) {
        return $this->db->where('staff_id', (int) $staff_id)->count_all_results('investor_certificates');
    }

    public function download($staff_id, $id) {
        return $this->db->where('staff_id', (int) $staff_id)->where('id', (int) $id)
            ->get('investor_certificates')->row_array();
    }

    private static function decimal_amount($amount) {
        $parts = explode('.', (string) $amount, 2);
        $whole = ltrim($parts[0], '0');
        return ($whole === '' ? '0' : $whole) . '.' . str_pad(substr($parts[1] ?? '', 0, 2), 2, '0');
    }

    public static function fingerprint($name, $amount) {
        return hash('sha256', json_encode(array('template' => 4, 'name' => $name, 'amount' => self::decimal_amount($amount), 'currency' => 'BDT')));
    }

    public function generate($staff_id, $investor, $renderer) {
        $staff_id = (int) $staff_id;
        if ($staff_id < 1) throw new RuntimeException('Invalid investor.');
        $lock = 'medimine_certificate_' . $staff_id;
        $locked = $this->db->query('SELECT GET_LOCK(?, 10) AS acquired', array($lock))->row_array();
        if (empty($locked['acquired'])) throw new RuntimeException('Certificate generation is busy. Please try again.');
        try {
            $summary = $this->summary($staff_id);
            if ((float) $summary['total_amount'] <= 0) throw new RuntimeException('An approved investment is required to generate a certificate.');
            $name = trim(($investor['name'] ?? '') . ' ' . ($investor['surname'] ?? ''));
            $name = $name ?: 'Investor #' . $staff_id;
            $fingerprint = self::fingerprint($name, $summary['total_amount']);
            $latest = $this->history($staff_id);
            if ($latest && hash_equals($latest[0]['fingerprint'], $fingerprint)) return $latest[0]['id'];
            $version = $latest ? (int) $latest[0]['version'] + 1 : 1;
            $reference = 'MM-IA-' . str_pad((string) $staff_id, 6, '0', STR_PAD_LEFT) . '-V' . str_pad((string) $version, 3, '0', STR_PAD_LEFT);
            $generated = (new DateTimeImmutable('now', new DateTimeZone('Asia/Dhaka')))->format('Y-m-d H:i:s');
            $snapshot = array('staff_id' => $staff_id, 'version' => $version, 'reference' => $reference,
                'investor_name' => $name, 'total_amount' => $summary['total_amount'], 'generated_at' => $generated);
            $content = $renderer->render($snapshot, $investor);
            $snapshot['fingerprint'] = $fingerprint;
            $snapshot['pdf_content'] = $content;
            if (!$this->db->insert('investor_certificates', $snapshot)) throw new RuntimeException('Could not save the certificate. Please try again.');
            return $this->db->insert_id();
        } finally {
            $this->db->query('SELECT RELEASE_LOCK(?)', array($lock));
        }
    }
}
