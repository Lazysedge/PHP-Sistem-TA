Schema::create('dosen', function (Blueprint $table) {
    $table->id();
    $table->string('nidn')->unique();
    $table->string('nama');
    $table->timestamps();
});
