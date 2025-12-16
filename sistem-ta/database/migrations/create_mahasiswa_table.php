Schema::create('mahasiswa', function (Blueprint $table) {
    $table->id();
    $table->string('nim')->unique();
    $table->string('nama');
    $table->timestamps();
});
