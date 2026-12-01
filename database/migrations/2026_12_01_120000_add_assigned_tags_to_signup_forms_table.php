<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * assigned_tags: Spektrix tag ids every submission receives without the
     * visitor being asked, e.g. a strand's own mailing list.
     *
     * button_label, tags_heading, statements_heading: let each form word its
     * call to action and the headings over its tick boxes. Spektrix's own tag
     * group names are internal ("NewsletterWebsiteSignUpTags"), so they are not
     * fit to show visitors.
     */
    public function up(): void
    {
        Schema::table('signup_forms', function (Blueprint $table) {
            $table->json('assigned_tags')->nullable()->after('tags');
            $table->string('button_label')->nullable()->after('intro');
            $table->string('tags_heading')->nullable()->after('button_label');
            $table->string('statements_heading')->nullable()->after('tags_heading');
        });
    }

    public function down(): void
    {
        Schema::table('signup_forms', function (Blueprint $table) {
            $table->dropColumn(['assigned_tags', 'button_label', 'tags_heading', 'statements_heading']);
        });
    }
};
