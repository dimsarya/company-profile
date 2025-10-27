<section id="kontak" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Hubungi Kami</h2>
            <p class="text-muted">
                Kami siap membantu Anda! Silakan hubungi kami melalui form di bawah ini atau lewat kontak yang tersedia.
            </p>
        </div>

        <div class="row g-4">
            {{-- Information Contact --}}
            <div class="col-lg-5">
                <div class="d-flex flex-column h-100 justify-content-center text-center">
                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Alamat</h5>
                        <p class="text-muted mb-0">Jl. Teknologi No. 10, Kediri, Indonesia</p>
                    </div>
                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-envelope-fill text-primary me-2"></i>Email</h5>
                        <p class="text-muted mb-0">info@a-teknologi.com</p>
                    </div>
                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-telephone-fill text-primary me-2"></i>Telepon</h5>
                        <p class="text-muted mb-0">+62 812-3456-7890</p>
                    </div>
                    <div class="d-flex gap-3 mt-3 justify-content-center text-center">
                        <a href="#" class="text-primary fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-primary fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-primary fs-4"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            {{-- End Information Contact --}}

            {{-- Form Contact --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4">
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="pesan" class="form-label">Pesan</label>
                                <textarea id="pesan" name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            {{-- End Form Contact --}}
        </div>
    </div>
</section>
