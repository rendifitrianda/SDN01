   <!-- Kontak -->
   <section id="contact" class="section">
       <div class="container">
           <div class="section-title">
               <h2>Hubungi Kami</h2>
               <p>Jangan ragu untuk menghubungi kami untuk informasi lebih lanjut</p>
           </div>

           <div class="row">
               <div class="col-lg-8">
                   <div class="contact-form">
                       <h4 class="mb-4">Kirim Pesan</h4>
                       <form action="{{ url('muara-pawan') }}" method="POST">
                           @csrf
                           <div class="row">
                               <div class="col-md-6 mb-3">
                                   <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap"
                                       required>
                               </div>
                               <div class="col-md-6 mb-3">
                                   <input type="email" class="form-control" name="email" placeholder="Email"
                                       required>
                               </div>
                           </div>
                           <div class="mb-3">
                               <input type="tel" class="form-control" name="no_hp" placeholder="Nomor Telepon">
                           </div>
                           <div class="mb-3">
                               <textarea class="form-control" rows="5" name="pesan" placeholder="Pesan Anda" required></textarea>
                           </div>
                           <button type="submit" class="btn btn-primary-custom">Kirim Pesan</button>
                       </form>
                   </div>
               </div>

               <div class="col-lg-4">
                   <div class="contact-info">
                       <h4 class="mb-4">Informasi Kontak</h4>
                       <ul>
                           <li>021-12345678</li>
                           <li>info@sdn01.sch.id</li>
                           <li>Jl. Merdeka No.1, Jakarta Pusat, DKI Jakarta</li>
                           <li>www.sdn01.sch.id</li>
                           <li>Senin - Jumat: 07:00 - 15:00</li>
                       </ul>
                   </div>
               </div>
           </div>
       </div>

   </section>
