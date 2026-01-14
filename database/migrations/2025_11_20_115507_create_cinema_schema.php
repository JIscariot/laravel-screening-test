<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    ToDo: Create a migration that creates all tables for the following user stories

    For an example on how a UI for an api using this might look like, please try to book a show at https://in.bookmyshow.com/.
    To not introduce additional complexity, please consider only one cinema.

    Please list the tables that you would create including keys, foreign keys and attributes that are required by the user stories.

    ## User Stories

    **Movie exploration**
    * As a user I want to see which films can be watched and at what times
    * As a user I want to only see the shows which are not booked out

    **Show administration**
    * As a cinema owner I want to run different films at different times
    * As a cinema owner I want to run multiple films at the same time in different showrooms

    **Pricing**
    * As a cinema owner I want to get paid differently per show
    * As a cinema owner I want to give different seat types a percentage premium, for example 50 % more for vip seat

    **Seating**
    * As a user I want to book a seat
    * As a user I want to book a vip seat/couple seat/super vip/whatever
    * As a user I want to see which seats are still available
    * As a user I want to know where I'm sitting on my ticket
    * As a cinema owner I don't want to configure the seating for every show
    */

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('duration_minutes');
            $table->timestamps();
        });

        /**
         * showrooms (halls)
         */
        Schema::create('showrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('capacity');
            $table->timestamps();
        });

        /**
         * seat_types (vip, couple, etc...)
         */
        Schema::create('seat_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price_multiplier', 5, 2); // e.g. 1.5 = +50%
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('showroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_type_id')->constrained();
            $table->string('row');
            $table->integer('number');
            $table->timestamps();
        });

        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained();
            $table->foreignId('showroom_id')->constrained();
            $table->dateTime('start_time');
            $table->decimal('base_price', 8, 2);
            $table->timestamps();

            $table->unique(['showroom_id', 'start_time']);
        });


        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->decimal('total_price', 8, 2);
            $table->timestamps();
        });


        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_id')->constrained();
            $table->decimal('final_price', 8, 2);
            $table->timestamps();

            $table->unique(['seat_id', 'booking_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
        Schema::dropIfExists('showrooms');
        Schema::dropIfExists('seat_types');
        Schema::dropIfExists('seats');
        Schema::dropIfExists('shows');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('booking_seats');
    }
};
