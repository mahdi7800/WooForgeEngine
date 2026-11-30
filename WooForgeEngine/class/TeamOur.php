<?php

class TeamOur extends CRUD
{
    use LocaleTrait;
    private wpdb $db;
    private string $table_team_our;
    private string $message =' ';

    public function __construct(){
        global $wpdb;
        $this->db = $wpdb;
        $this->table_team_our = $wpdb->prefix . 'wooen_team_our';
    }

    protected function wooen_insert(): void
    {
        // TODO: Implement wooen_insert() method.
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
            if (!isset($_POST['_nonce_tns_setting_teamOur']) || !wp_verify_nonce($_POST['_nonce_tns_setting_teamOur'], '_nonce_tns_setting_teamOur')) {
                $this->message = '<div class="notice notice-error is-dismissible"><p>Security validation failed while creating the FAQ question and answer!</p></div>';
            } else {
                $data = [
                    'first_name' => '',
                    'last_name' => '',
                    'email' => '',
                    'bio' => '',
                    'birth_date' => '',
                    'hire_date' => '',
                    'city' => '',
                    'social_links' => [],
                    'position' => ''
                ];
                $format = ['%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'];
                $table = $this->table_team_our;
                $stmt = $this->db->insert($table, $data, $format);
                if ($this->setLocale() === 'fa_IR') {
                    if ($stmt) {
                        $this->message = '<div class="notice notice-success is-dismissible"><p>عضو تیم با موفقیت اضافه شد!</p></div>';
                    } else {
                        $this->message = '<div class="notice notice-error is-dismissible"><p>افزودن عضو تیم ناموفق بود!</p></div>';
                    }
                } else {
                    if ($stmt) {
                        $this->message = '<div class="notice notice-success is-dismissible"><p>Team member added successfully!</p></div>';
                    } else {
                        $this->message = '<div class="notice notice-error is-dismissible"><p>Failed to add team member!</p></div>';
                    }
                }
            }
        }
    }
    protected function wooen_update()
    {

    }
    protected function wooen_delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET'){
            if (isset($_GET['action']) && $_GET['action']=='delete' && isset($_GET['id'])){
                $user_id = intval($_GET['id']);
                $where = ['id' => $user_id];
                $where_format = ['%d'];
                $stmt = $this->db->delete($this->table_team_our,$where,$where_format);
                if ($this->setLocale() ==='fa_IR') {
                    if ($stmt) {
                        $this->message = '<div class="notice notice-success is-dismissible"><p>عضو تیم با موفقیت حذف شد!</p></div>';
                    } else {
                        $this->message = '<div class="notice notice-error is-dismissible"><p>حذف عضو تیم ناموفق بود!</p></div>';
                    }
                }else{
                    if ($stmt) {
                        $this->message = '<div class="notice notice-success is-dismissible"><p>Team member deleted successfully!</p></div>';
                    }else {
                        $this->message = '<div class="notice notice-error is-dismissible"><p>Failed to delete team member!</p></div>';
                    }
                }
            }
        }
    }


    public function wooen_select(): array
    {
        $stmt = $this->db->get_results($this->db->prepare("SELECT * FROM {$this->table_team_our} ORDER BY position ASC"),ARRAY_A);
        return (array) $stmt;
    }


    public function wooen_select_team_our_front(): array
    {
        $stmt = $this->db->get_results($this->db->prepare("SELECT * FROM {$this->table_team_our} ORDER BY position ASC"),ARRAY_A);
        return (array) $stmt;
    }

    public function wooen_team_our_count() : int {
        return (int) $this->db->get_var("SELECT COUNT(*) FROM {$this->table_team_our}");
    }

    public function gat_message(): string
    {
      return $this->message;
    }

}
