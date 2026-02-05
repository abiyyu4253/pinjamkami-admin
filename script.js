/* =========================================================================
   Dropdown Tahun & Hari (generate option ke select)
   ========================================================================= */
window.addEventListener("DOMContentLoaded", () => {
  const tahunSelect = document.getElementById("tahunSelect");
  const hariSelect = document.getElementById("hariSelect");

  if (tahunSelect) {
    for (let y = 2015; y <= 2025; y++) {
      const opt = document.createElement("option");
      opt.value = y;
      opt.textContent = y;
      tahunSelect.appendChild(opt);
    }
  }

  if (hariSelect) {
    for (let d = 1; d <= 31; d++) {
      const s = d < 10 ? "0" + d : d;
      const opt = document.createElement("option");
      opt.value = s;
      opt.textContent = s;
      hariSelect.appendChild(opt);
    }
  }
});

/* =========================================================================
   Utility: toggle dropdowns in sidebar
   ========================================================================= */
function toggleDropdown(id) {
  const el = document.getElementById(id);
  if (el) {
    el.style.display = el.style.display === "block" ? "none" : "block";
  }
}

/* =========================================================================
   Navigasi antar konten (Dashboard, Laporan, Pengaturan, dll)
   ========================================================================= */
function showContent(contentId, el) {
  // sembunyikan semua section
  document.querySelectorAll(".content-section").forEach((s) => {
    s.style.display = "none";
  });

  // tampilkan section yang diminta
  const target = document.getElementById(contentId);
  if (target) target.style.display = "block";

  // atur menu sidebar aktif
  document.querySelectorAll(".menu a").forEach((a) =>
    a.classList.remove("active")
  );
  if (el && el.classList) el.classList.add("active");
}

/* =========================================================================
   Logout Modal
   ========================================================================= */
function showLogoutModal() {
  const modal = document.getElementById("logoutModal");
  if (modal) {
    modal.classList.remove("hidden");
    modal.style.display = "flex";
  }
}
function hideLogoutModal() {
  const modal = document.getElementById("logoutModal");
  if (modal) {
    modal.classList.add("hidden");
    modal.style.display = "none";
  }
}
function doLogout() {
  window.location.href = "login.php"; // contoh redirect
}

/* =========================================================================
   Laporan Handlers
   ========================================================================= */
function handleSimpan() {
  const t = document.getElementById("tahunSelect").value;
  const b = document.getElementById("bulanSelect").value;
  const h = document.getElementById("hariSelect").value;
  const nama = document.getElementById("namaLaporan").value || "(nama kosong)";
  const sub = document.getElementById("subLaporan").value || "(sub kosong)";

  alert(
    `Simpan Saldo\nTahun: ${t}\nBulan: ${b}\nHari: ${h}\nLaporan: ${nama}\nSub: ${sub}`
  );
}

function handleExcel() {
  const nama = document.getElementById("namaLaporan").value || "laporan";
  const csv = "Kolom1,Kolom2\n100,200\n300,400";
  const blob = new Blob([csv], { type: "text/csv" });
  const url = URL.createObjectURL(blob);

  const a = document.createElement("a");
  a.href = url;
  a.download = nama + ".csv";
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function handlePreview() {
  const t = document.getElementById("tahunSelect").value;
  const b =
    document.getElementById("bulanSelect").options[
      document.getElementById("bulanSelect").selectedIndex
    ].text;
  const h = document.getElementById("hariSelect").value;
  const nama = document.getElementById("namaLaporan").value || "(nama kosong)";
  const sub = document.getElementById("subLaporan").value || "(sub kosong)";

  const info = `<strong>Preview:</strong><br/>Laporan: ${nama} (${sub})<br/>Periode: ${
    h ? h + " " : ""
  }${b} ${t}`;
  document.getElementById("laporanInfo").innerHTML = info;

  document.getElementById("laporanPreview").innerHTML = `
    <pre style="white-space:pre-wrap; margin:0;">
(Ini hanya preview dummy)
- Periode: ${h ? h + " " : ""}${b} ${t}
- Nama Laporan: ${nama}
- Sub Laporan: ${sub}

Data contoh:
A\tB\tC
100\t200\t300
400\t500\t600
</pre>`;
}

/* =========================================================================
   Chart.js Dashboard
   ========================================================================= */
(function initChart() {
  const ctx = document.getElementById("chart");
  if (!ctx) return;

  new Chart(ctx, {
    type: "line",
    data: {
      labels: [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "Mei",
        "Jun",
        "Jul",
        "Agu",
        "Sep",
        "Okt",
        "Nov",
        "Des",
      ],
      datasets: [
        {
          label: "Pendapatan",
          data: [0, 0, 0, 0, 0, 0, 2000000, 6000000, 6000000, 6000000, 6000000, 6000000],
          borderColor: "green",
          borderWidth: 2,
          fill: false,
        },
        {
          label: "Beban",
          data: [0, 0, 0, 0, 0, 0, 0, 1000000, 1000000, 1000000, 1000000, 1000000],
          borderColor: "orange",
          borderWidth: 2,
          fill: false,
        },
        {
          label: "Laba",
          data: [0, 0, 0, 0, 0, 0, 2000000, 4000000, 4000000, 4000000, 4000000, 4000000],
          borderColor: "blue",
          borderWidth: 2,
          fill: false,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: {
          min: 0,
          max: 6000000,
          ticks: {
            stepSize: 2000000,
            callback: function (v) {
              return "Rp " + v.toLocaleString("id-ID");
            },
          },
        },
      },
    },
  });
})();

/* =========================================================================
   Pengaturan (switch menu kiri -> konten kanan)
   ========================================================================= */
function showPengaturan(tab) {
  document.querySelectorAll(".pengaturan-panel").forEach((p) => {
    p.style.display = "none";
  });
  const target = document.getElementById("pengaturan-" + tab);
  if (target) target.style.display = "block";

  // highlight menu aktif
  document.querySelectorAll(".pengaturan-menu a").forEach((a) =>
    a.classList.remove("active")
  );
  const link = document.querySelector(
    `.pengaturan-menu a[onclick="showPengaturan('${tab}')"]`
  );
  if (link) link.classList.add("active");
}

/* =========================================================================
   Settings Panel (kanan bawah, tombol gear)
   ========================================================================= */
function toggleSettings() {
  document.getElementById("settingsPanel").classList.toggle("active");
}

function changeColor(color) {
  document.body.style.background = color;
}

function setSidebar(type) {
  alert("Sidebar type set to: " + type);
}

const darkModeSwitch = document.getElementById("darkMode");
if (darkModeSwitch) {
  darkModeSwitch.addEventListener("change", function () {
    if (this.checked) {
      document.body.style.background = "#222";
      document.body.style.color = "#fff";
    } else {
      document.body.style.background = "#f4f6f9";
      document.body.style.color = "#000";
    }
  });
}
/* =========================================================================
   Personalisasi SOP (submenu dinamis)
   ========================================================================= */
    function loadSOP(menu) {
      let sopContent = document.getElementById("sopContent");
      if (!sopContent) return;

      let html = "";

      switch (menu) {
        case "identitas":
          html = `
            <h3>Identitas Lembaga</h3>
            <p>ID: 1</p>
            <p>Kode Kec: 32.06.30</p>
            <p>Nama: UPK DAPM Mandiri Sejahtera</p>
            <p>Badan Hukum No: AHU-0070319.AH.01.07</p>
            <p>Telp: 0265-2553085</p>
            <p>Email: demo@yahoo.com</p>
            <p>Alamat: Kec. Kandangan, Kabupaten Magelang, Jawa Tengah</p>
            <button class="btn">Simpan</button>
          `;
          break;

        case "pengelola":
      html = `
        <h3>Sebutan Pengelola</h3>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <!-- Kolom Kiri -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Sebutan Pengawas</td>
                <td><div contenteditable="true">Badan Pengawas</div></td>
              </tr>
              <tr>
                <td>Sebutan Kepala Lembaga</td>
                <td><div contenteditable="true">Kepala</div></td>
              </tr>
              <tr>
                <td>Sebutan Kabag Keuangan</td>
                <td><div contenteditable="true">Kabag.Keuangan</div></td>
              </tr>
            </table>
          </div>

          <!-- Kolom Kanan -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Sebutan Verifikator</td>
                <td><div contenteditable="true">Staf bagian pelayanan</div></td>
              </tr>
              <tr>
                <td>Sebutan Kabag Administrasi</td>
                <td><div contenteditable="true">Kabag.pelayanan & kredit</div></td>
              </tr>
              <tr>
                <td>BKK / BKM</td>
                <td><div contenteditable="true">Dewi</div></td>
              </tr>
            </table>
          </div>
        </div>
        <button class="btn-black" onclick="alert('Perubahan sebutan pengelola berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;


      case "pinjaman":
      html = `
        <h3>Sistem Pinjaman</h3>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <!-- Kolom Kiri -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Default Jasa (%)</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
              <tr>
                <td>Default Angka (%)</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
            </table>
          </div>

          <!-- Kolom Kanan -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Pembulatan</td>
                <td>
                  <select style="padding:6px; border-radius:6px;">
                    <option value="500">500</option>
                    <option value="1000">1000</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Sistem Pembulatan</td>
                <td>
                  <select style="padding:6px; border-radius:6px;">
                    <option value="up">Ke Atas</option>
                    <option value="down">Ke Bawah</option>
                  </select>
                </td>
              </tr>
            </table>
          </div>
        </div>
        <button class="btn-black" onclick="alert('Perubahan sistem pinjaman berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;


        case "simpanan":
      html = `
        <h3>Sistem Simpanan</h3>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <!-- Kolom Kiri -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Hitung Bunga</td>
                <td><div contenteditable="true">Saldo Rata-rata</div></td>
              </tr>
              <tr>
                <td>Minimal Saldo untuk mendapat Bunga</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
              <tr>
                <td>Default Besaran Bunga (%)</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
              <tr>
                <td>Default Admin Bulanan</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
            </table>
          </div>

          <!-- Kolom Kanan -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Tanggal Perhitungan Bunga</td>
                <td><div contenteditable="true">1</div></td>
              </tr>
              <tr>
                <td>Minimal Bunga untuk dikenai Pajak</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
              <tr>
                <td>Default Besaran Pajak Bunga (%)</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
              <tr>
                <td>Default Admin Buka Rekening</td>
                <td><div contenteditable="true">0</div></td>
              </tr>
            </table>
          </div>
        </div>
        <button class="btn-black" onclick="alert('Perubahan sistem simpanan berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;


        case "asuransi":
      html = `
        <h3>Sistem Asuransi</h3>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <!-- Kolom Kiri -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Nama Asuransi</td>
                <td><div contenteditable="true">Asuransi KSK</div></td>
              </tr>
              <tr>
                <td>Usia Maksimal (tahun)</td>
                <td><div contenteditable="true" oninput="this.innerText=this.innerText.replace(/[^0-9]/g,'').slice(0,3)">100</div></td>
              </tr>
            </table>
          </div>

          <!-- Kolom Kanan -->
          <div style="flex:1; min-width:260px;">
            <table class="detail-table">
              <tr>
                <td>Jenis Asuransi</td>
                <td>
                  <select style="padding:6px; border-radius:6px;">
                    <option value="pokok">Pokok</option>
                    <option value="pokok_jasa">Pokok dan Jasa</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Presentase Premi (%)</td>
                <td><div contenteditable="true">1</div></td>
              </tr>
            </table>
          </div>
        </div>
        <button class="btn-black" onclick="alert('Perubahan sistem asuransi berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;


      case "spk":
      html = `
        <h3>Redaksi Dokumen SPK</h3>
        <div class="toolbar">
          <button type="button" onclick="formatDoc('bold')"><b>B</b></button>
          <button type="button" onclick="formatDoc('italic')"><i>I</i></button>
          <button type="button" onclick="formatDoc('underline')"><u>U</u></button>
          <button type="button" onclick="formatDoc('insertUnorderedList')">• List</button>
          <button type="button" onclick="formatDoc('insertOrderedList')">1. List</button>
          <button type="button" onclick="formatDoc('removeFormat')">Tx</button>
        </div>
        <div id="editorSPK" contenteditable="true" class="editor-area">
          <p>Tulis redaksi dokumen SPK di sini...</p>
        </div>
        <button class="btn-black" onclick="alert('Redaksi dokumen SPK berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;
    function formatDoc(cmd) {
      document.execCommand(cmd, false, null);
    }


      case "logo":
      html = `
        <h3>Upload Logo</h3>
        <div style="margin-bottom:15px;">
          <input type="file" id="logoInput" accept="image/*" onchange="previewLogo(event)" />
        </div>
        <div style="margin-bottom:15px;">
          <img id="logoPreview" src="default-logo.png" alt="Logo" style="max-width:200px; border:1px solid #ddd; padding:5px; border-radius:6px;"/>
        </div>
        <button class="btn-black" onclick="alert('Logo berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;
    function previewLogo(event) {
      const logoPreview = document.getElementById("logoPreview");
      logoPreview.src = URL.createObjectURL(event.target.files[0]);
    }


        case "whatsapp":
      html = `
        <h3>Pengaturan WhatsApp</h3>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">

          <!-- Kolom Kiri: Pesan Tagihan -->
          <div style="flex:1; min-width:300px;">
            <h4>Pesan Tagihan</h4>
            <div style="max-height:250px; overflow-y:auto; border:1px solid #ddd; border-radius:6px; padding:10px; background:#fff; margin-bottom:15px;">
              <pre style="white-space:pre-wrap; font-family:inherit; margin:0;">
    Yth. Kelompok {Nama Kelompok} {Nama Desa},

    Diinformasikan bahwa kewajiban angsuran kelompok anda: 
    Pokok   : Rp. {Angsuran Pokok}
    Jasa    : Rp. {Angsuran Jasa} 
    Jatuh tempo tanggal {Tanggal Jatuh Tempo}.

    Mohon segera melakukan pembayaran paling lambat tanggal {Tanggal Bayar}.

    Terima kasih atas perhatiannya!

    Salam,
    {User Login}
    Nomor Telepon: {Telpon}

    *Abaikan pesan ini jika sudah melakukan pembayaran
              </pre>
            </div>
          </div>

          <!-- Kolom Kanan: Pesan Angsuran -->
          <div style="flex:1; min-width:300px;">
            <h4>Pesan Angsuran</h4>
            <div style="max-height:250px; overflow-y:auto; border:1px solid #ddd; border-radius:6px; padding:10px; background:#fff; margin-bottom:15px;">
              <pre style="white-space:pre-wrap; font-family:inherit; margin:0;">
    Yth. Kelompok {Nama Kelompok} {Nama Desa},

    Terima kasih atas pembayaran angsuran anda.
    Rincian Pembayaran:
    Pokok   : Rp. {Angsuran Pokok}
    Jasa    : Rp. {Angsuran Jasa}

    Pembayaran telah kami terima pada {Tanggal Angsuran}.

    Salam,
    {User Login}
    Nomor Telepon: {Telpon}

    *Abaikan pesan ini jika sudah melakukan pembayaran
              </pre>
            </div>
          </div>

        </div>
        <button class="btn-black" onclick="alert('Pengaturan WhatsApp berhasil disimpan!')">💾 Simpan Perubahan</button>
      `;
      break;


        default:
          html = `<p>Silakan pilih sub menu Personalisasi SOP.</p>`;
      }

      sopContent.innerHTML = html;
    }

/* =========================================================================
   Default Load: tampilkan Dashboard
   ========================================================================= */
// === Multi-page safe default loader ===
// === Multi-page safe loader ===
window.addEventListener("load", function () {
  const sections = Array.from(document.querySelectorAll(".content-section"));
  if (sections.length <= 1) {
    // Halaman multi-page: biarkan section yang ada tetap tampil
    const only = sections[0];
    if (only) only.style.display = "block";
  } else {
    // Mode one-page: sembunyikan semua lalu tampilkan dashboard
    sections.forEach((s) => (s.style.display = "none"));
    const dash = document.getElementById("dashboardContent") || sections[0];
    if (dash) dash.style.display = "block";
  }

  // Tandai link aktif + buka dropdown parent-nya
  const here = location.pathname.split("/").pop() || "dashboard_separated.php";
  const link = document.querySelector(`.menu a[href="${here}"]`);
  if (link) {
    link.classList.add("active");
    const dd = link.closest(".dropdown-content");
    if (dd) dd.style.display = "block";
  }
});

/* =========================================================================
   tahapan perguliran
   ========================================================================= */

  const tabButtons = document.querySelectorAll(".tab-btn");
  const tabContents = document.querySelectorAll(".tab-content");

  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      // reset
      tabButtons.forEach(b => b.classList.remove("active"));
      tabContents.forEach(c => c.classList.remove("active"));

      // aktifkan tab dipilih
      btn.classList.add("active");
      document.getElementById(btn.dataset.tab).classList.add("active");
    });
  });
//
// semua folder bisa double-click untuk toggle sub-folder
  document.querySelectorAll(".folder").forEach(folder => {
    folder.addEventListener("dblclick", () => {
      let nested = folder.nextElementSibling;
      if (nested && nested.classList.contains("nested")) {
        nested.classList.toggle("active");
      }
    });
  });
  // === Guard agar showContent aman di multi-page ===
(function () {
  const __showContent = window.showContent;
  window.showContent = function (contentId, el) {
    const sections = document.querySelectorAll(".content-section");
    if (sections.length <= 1) {
      const only = sections[0];
      if (only) only.style.display = "block";
      if (el && el.classList) el.classList.add("active");
      return;
    }
    if (typeof __showContent === "function") return __showContent(contentId, el);
  };
})();
