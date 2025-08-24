 <!-- ======= Sidebar ======= -->
 <aside id="sidebar" class="sidebar">

     <ul class="sidebar-nav" id="sidebar-nav">

         <li class="nav-item">
             <a class="nav-link " href="index.html">
                 <i class="bi bi-grid"></i>
                 <span>Dashboard</span>
             </a>
         </li><!-- End Dashboard Nav -->

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/pengguna') }}">
                 <i class="bi bi-person-plus"></i>
                 <span>Tambah Pengguna</span>
             </a>
         </li><!-- End Contact Page Nav -->
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/siswa') }}">
                 <i class="bi bi-people"></i>
                 <span>Siswa</span>
             </a>
         </li>
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/guru') }}">
                 <i class="bi bi-person-workspace"></i>
                 <span>Guru</span>
             </a>
         </li>
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/kelas') }}">
                 <i class="bi bi-building"></i>
                 <span>Kelas</span>
             </a>
         </li>
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/wali-murid') }}">
                 <i class="bi bi-people-fill"></i>
                 <span>Wali</span>
             </a>
         </li>
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/mapel') }}">
                 <i class="bi bi-book"></i>
                 <span>Mapel</span>
             </a>
         </li>
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ url('admin/jadwal') }}">
                 <i class="bi bi-clock"></i>
                 <span>Jadwal</span>
             </a>
         </li>
     </ul>
 </aside><!-- End Sidebar-->
