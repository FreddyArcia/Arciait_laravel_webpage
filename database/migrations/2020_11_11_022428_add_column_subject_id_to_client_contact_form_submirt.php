<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSubjectIdToClientContactFormSubmirt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('client_contact_form_submit', function (Blueprint $table) {
            $table->unsignedBigInteger('contact_form_subject_id')->after('message');
            $table->foreign('contact_form_subject_id')
                ->references('id')
                ->on('contact_form_submit_subject');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('client_contact_form_submit', function (Blueprint $table) {
            $table->dropForeign('contact_form_subject_id');
            $table->dropColumn('contact_form_subject_id');
        });
    }
}
