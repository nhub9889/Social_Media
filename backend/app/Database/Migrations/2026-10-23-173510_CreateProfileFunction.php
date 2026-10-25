<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProfileFunction extends Migration
{
    public function up()
    {
        $this->db->query('CREATE FUNCTION update_profile(id INTEGER, p_firstname VARCHAR, p_lastname VARCHAR, p_birthday DATE, p_gender BOOLEAN, p_background VARCHAR) RETURNS void
        LANGUAGE plpgsql AS $$
            BEGIN
            UPDATE profiles SET firstname = p_firstname, lastname = p_lastname, gender = p_gender, background = p_background
            WHERE user_id = id;
            END;
        $$');

    }

    public function down()
    {
        $this->db->query('DROP FUNCTION IF EXISTS update_profile(INTEGER, VARCHAR, VARCHAR, DATE, BOOLEAN, VARCHAR');
    }
}
