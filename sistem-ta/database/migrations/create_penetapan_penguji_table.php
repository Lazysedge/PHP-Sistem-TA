Schema::create('penetapan_penguji', function (Blueprint $table) {
    $table->id();
    $table->foreignId('mahasiswa_id')->constrained('mahasiswa');
    $table->date('tanggal_ujian')->nullable();
    $table->enum('status', ['Belum ditetapkan', 'Ditetapkan'])->default('Belum ditetapkan');
    $table->timestamps();
});
