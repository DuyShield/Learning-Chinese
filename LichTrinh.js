// ===== Dữ liệu tĩnh: các ngày đã học (định dạng YYYY-MM-DD) =====
const lichSuHoc = {
    "2026-11-02": [{ loai: "tu-vung", noiDung: "Học 15 từ mới HSK1", phut: 30 }],
    "2026-11-03": [{ loai: "ngu-phap", noiDung: "Câu chữ 是", phut: 20 }, { loai: "tu-vung", noiDung: "Ôn 10 từ vựng", phut: 15 }],
    "2026-11-04": [{ loai: "nghe-noi", noiDung: "Luyện phát âm thanh điệu", phut: 25 }],
    "2026-11-05": [{ loai: "luyen-viet", noiDung: "Viết 8 chữ Hán cơ bản", phut: 30 }],
    "2026-11-06": [{ loai: "tu-vung", noiDung: "Học 12 từ chủ đề gia đình", phut: 35 }],
    "2026-11-09": [{ loai: "ngu-phap", noiDung: "Câu hỏi với 吗", phut: 25 }],
    "2026-11-10": [{ loai: "nghe-noi", noiDung: "Nghe hội thoại chào hỏi", phut: 20 }],
    "2026-11-12": [{ loai: "tu-vung", noiDung: "Học 10 từ chủ đề số đếm", phut: 25 }],
    "2026-11-13": [{ loai: "luyen-viet", noiDung: "Luyện viết bộ thủ", phut: 40 }],
    "2026-11-14": [{ loai: "ngu-phap", noiDung: "Trợ từ kết cấu 的", phut: 30 }],
    "2026-11-15": [{ loai: "nghe-noi", noiDung: "Luyện nói giới thiệu bản thân", phut: 20 }],
    "2026-11-18": [{ loai: "tu-vung", noiDung: "Ôn tập từ vựng tuần", phut: 45 }],
    "2026-11-20": [{ loai: "ngu-phap", noiDung: "Trợ từ động thái 了", phut: 30 }],
    "2026-11-21": [{ loai: "tu-vung", noiDung: "Học 15 từ chủ đề mua sắm", phut: 35 }],
    "2026-11-22": [{ loai: "nghe-noi", noiDung: "Nghe bài: Đi mua sắm", phut: 25 }, { loai: "luyen-viet", noiDung: "Viết 5 chữ mới", phut: 15 }],
    "2026-11-23": [{ loai: "ngu-phap", noiDung: "Câu so sánh với 比", phut: 30 }],
    "2026-11-24": [{ loai: "tu-vung", noiDung: "Học 10 từ chủ đề thời tiết", phut: 25 }],
    "2026-11-26": [{ loai: "luyen-viet", noiDung: "Luyện viết câu ngắn", phut: 30 }],
    "2026-11-27": [{ loai: "tu-vung", noiDung: "Ôn 20 từ vựng HSK1", phut: 40 }],
    "2026-11-28": [{ loai: "ngu-phap", noiDung: "Hành động đang diễn ra 正在…呢", phut: 25 }],
    "2026-11-29": [{ loai: "nghe-noi", noiDung: "Luyện nói gọi món ăn", phut: 30 }]
};

const loaiHoatDong = {
    "tu-vung":    { ten: "Từ vựng",    icon: "fa-layer-group" },
    "ngu-phap":   { ten: "Ngữ pháp",   icon: "fa-graduation-cap" },
    "nghe-noi":   { ten: "Nghe / Nói", icon: "fa-headphones" },
    "luyen-viet": { ten: "Luyện viết", icon: "fa-pen-nib" },
    "diem-danh":  { ten: "Điểm danh",  icon: "fa-fire" }
};

const thuTrongTuan = ["Chủ Nhật", "Thứ Hai", "Thứ Ba", "Thứ Tư", "Thứ Năm", "Thứ Sáu", "Thứ Bảy"];

let xp = 320;
let capDo = 2;
const XP_MOI_CAP = 500;

const homNay = new Date();
homNay.setHours(0, 0, 0, 0);

let thangXem = homNay.getMonth();
let namXem = homNay.getFullYear();
let ngayChon = new Date(homNay);

// ===== Tiện ích =====
const $ = (id) => document.getElementById(id);

function khoaNgay(d) {
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return `${d.getFullYear()}-${m}-${day}`;
}

function cungNgay(a, b) {
    return khoaNgay(a) === khoaNgay(b);
}

function thongBao(text) {
    const toast = $("toast");
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2000);
}

// ===== Chuỗi ngày học liên tiếp =====
function tinhChuoiHienTai() {
    const d = new Date(homNay);
    // Nếu hôm nay chưa học thì tính từ hôm qua
    if (!lichSuHoc[khoaNgay(d)]) d.setDate(d.getDate() - 1);
    let chuoi = 0;
    while (lichSuHoc[khoaNgay(d)]) {
        chuoi++;
        d.setDate(d.getDate() - 1);
    }
    return chuoi;
}

// ===== Thống kê: chuỗi, cấp, XP =====
function veThongKe() {
    $("streak").textContent = tinhChuoiHienTai();
    $("level").textContent = capDo;
    $("xp").textContent = xp;
    $("xpMax").textContent = XP_MOI_CAP;
    $("xpFill").style.width = Math.min(100, (xp / XP_MOI_CAP) * 100) + "%";

    const daDiemDanh = !!lichSuHoc[khoaNgay(homNay)]?.some((h) => h.loai === "diem-danh");
    const btn = $("btnCheckin");
    btn.disabled = daDiemDanh;
    btn.querySelector("span").textContent = daDiemDanh
        ? "Đã điểm danh hôm nay, hẹn gặp lại ngày mai!"
        : "Điểm danh nhận 50 XP hôm nay";
}

function diemDanh() {
    const key = khoaNgay(homNay);
    if (!lichSuHoc[key]) lichSuHoc[key] = [];
    lichSuHoc[key].push({ loai: "diem-danh", noiDung: "Điểm danh hằng ngày (+50 XP)", phut: 5 });

    xp += 50;
    if (xp >= XP_MOI_CAP) {
        xp -= XP_MOI_CAP;
        capDo++;
        thongBao(`🎉 Chúc mừng! Bạn đã lên cấp ${capDo}`);
    } else {
        thongBao("🔥 Điểm danh thành công, +50 XP");
    }

    try { localStorage.setItem("diemDanh", key); } catch (e) {}

    ngayChon = new Date(homNay);
    thangXem = homNay.getMonth();
    namXem = homNay.getFullYear();
    veThongKe();
    veLich();
}

// ===== Lịch tháng =====
function veLich() {
    $("calMonth").textContent = `Tháng ${thangXem + 1}, ${namXem}`;

    const ngayDau = new Date(namXem, thangXem, 1);
    const soNgay = new Date(namXem, thangXem + 1, 0).getDate();
    const oTrong = (ngayDau.getDay() + 6) % 7; // Lịch bắt đầu từ Thứ Hai

    let html = "";
    for (let i = 0; i < oTrong; i++) html += `<span class="cal-day blank"></span>`;

    for (let d = 1; d <= soNgay; d++) {
        const ngay = new Date(namXem, thangXem, d);
        const lop = ["cal-day"];
        if (lichSuHoc[khoaNgay(ngay)]) lop.push("studied");
        if (cungNgay(ngay, homNay)) lop.push("today");
        if (cungNgay(ngay, ngayChon)) lop.push("selected");
        if (ngay > homNay) lop.push("future");
        html += `<button class="${lop.join(" ")}" data-day="${d}">${d}</button>`;
    }

    $("calDays").innerHTML = html;

    $("calDays").querySelectorAll("button.cal-day").forEach((btn) => {
        btn.onclick = function () {
            ngayChon = new Date(namXem, thangXem, Number(this.dataset.day));
            veLich();
        };
    });

    veChiTietNgay();
    veTongKet(soNgay);
}

function veChiTietNgay() {
    const d = ngayChon;
    $("detailDate").innerHTML = `${thuTrongTuan[d.getDay()]}, ${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`
        + (cungNgay(d, homNay) ? ` <span class="tag-today">Hôm nay</span>` : "");

    const ds = lichSuHoc[khoaNgay(d)];
    const list = $("detailList");

    if (d > homNay) {
        list.innerHTML = `<div class="detail-empty"><i class="fa-regular fa-hourglass"></i><p>Ngày này chưa đến</p></div>`;
        return;
    }

    if (!ds) {
        list.innerHTML = `<div class="detail-empty"><i class="fa-regular fa-calendar-xmark"></i>
            <p>Không có hoạt động nào trong ngày này</p></div>`;
        return;
    }

    const tongPhut = ds.reduce((s, h) => s + h.phut, 0);
    list.innerHTML = ds.map((h) => `
        <div class="activity ${h.loai}">
            <span class="act-icon"><i class="fa-solid ${loaiHoatDong[h.loai].icon}"></i></span>
            <div class="act-text">
                <small>${loaiHoatDong[h.loai].ten}</small>
                <p>${h.noiDung}</p>
            </div>
            <span class="act-time">${h.phut}p</span>
        </div>
    `).join("") + `<p class="detail-total"><i class="fa-regular fa-clock"></i> Tổng: <b>${tongPhut} phút</b></p>`;
}

function veTongKet(soNgay) {
    let ngayHoc = 0, tongPhut = 0, chuoi = 0, chuoiMax = 0;

    for (let d = 1; d <= soNgay; d++) {
        const ds = lichSuHoc[khoaNgay(new Date(namXem, thangXem, d))];
        if (ds) {
            ngayHoc++;
            tongPhut += ds.reduce((s, h) => s + h.phut, 0);
            chuoi++;
            chuoiMax = Math.max(chuoiMax, chuoi);
        } else {
            chuoi = 0;
        }
    }

    $("summaryTitle").textContent = `Tổng kết tháng ${thangXem + 1}`;
    $("sumDays").textContent = `${ngayHoc}/${soNgay} ngày`;
    $("sumTime").textContent = `${ngayHoc ? Math.round(tongPhut / ngayHoc) : 0} phút/ngày`;
    $("sumStreak").textContent = `${chuoiMax} ngày`;
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    // Khôi phục điểm danh hôm nay (nếu đã điểm danh trước đó)
    try {
        if (localStorage.getItem("diemDanh") === khoaNgay(homNay)) {
            const key = khoaNgay(homNay);
            lichSuHoc[key] = lichSuHoc[key] || [];
            lichSuHoc[key].push({ loai: "diem-danh", noiDung: "Điểm danh hằng ngày (+50 XP)", phut: 5 });
            xp += 50;
        }
    } catch (e) {}

    $("todayText").textContent = `${thuTrongTuan[homNay.getDay()]}, ngày ${homNay.getDate()} tháng ${homNay.getMonth() + 1}, ${homNay.getFullYear()}`;

    veThongKe();
    veLich();

    $("btnCheckin").onclick = diemDanh;

    $("btnPrev").onclick = () => {
        thangXem--;
        if (thangXem < 0) { thangXem = 11; namXem--; }
        veLich();
    };

    $("btnNext").onclick = () => {
        thangXem++;
        if (thangXem > 11) { thangXem = 0; namXem++; }
        veLich();
    };

    $("btnToday").onclick = () => {
        thangXem = homNay.getMonth();
        namXem = homNay.getFullYear();
        ngayChon = new Date(homNay);
        veLich();
    };

    // Menu trên điện thoại
    $("btnMenu").onclick = () => {
        $("sidebar").classList.add("open");
        $("overlay").classList.add("show");
    };
    $("overlay").onclick = () => {
        $("sidebar").classList.remove("open");
        $("overlay").classList.remove("show");
    };
});