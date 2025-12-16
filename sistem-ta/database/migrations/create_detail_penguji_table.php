Schema::create('detail_penguji', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penetapan_id')->constrained('penetapan_penguji');
    $table->foreignId('dosen_id')->constrained('dosen');
    $table->enum('status', ['Bersedia', 'Tidak Bersedia'])->default('Bersedia');
    $table->timestamps();
});
