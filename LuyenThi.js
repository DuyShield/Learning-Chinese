// ===== Dữ liệu tĩnh (dữ liệu mẫu, chỉnh lại theo đề thật của bạn) =====
const capDoHSK = {
    hsk20: [
        { cap: "1", soDe: 10, nguoiLam: "1,7k", soCau: 40,  phut: 40,  diemToiDa: 200, diemDat: 120, phan: { "Nghe": 20, "Đọc": 20 } },
        { cap: "2", soDe: 10, nguoiLam: "1,5k", soCau: 60,  phut: 55,  diemToiDa: 200, diemDat: 120, phan: { "Nghe": 35, "Đọc": 25 } },
        { cap: "3", soDe: 12, nguoiLam: "2,3k", soCau: 80,  phut: 90,  diemToiDa: 300, diemDat: 180, phan: { "Nghe": 40, "Đọc": 30, "Viết": 10 } },
        { cap: "4", soDe: 12, nguoiLam: "1,9k", soCau: 100, phut: 105, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 45, "Đọc": 40, "Viết": 15 } },
        { cap: "5", soDe: 8,  nguoiLam: "980",  soCau: 100, phut: 125, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 45, "Đọc": 45, "Viết": 10 } },
        { cap: "6", soDe: 6,  nguoiLam: "640",  soCau: 101, phut: 140, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 50, "Đọc": 50, "Viết": 1 } }
    ],
    hsk30: [
        { cap: "1",   soDe: 5, nguoiLam: "820", soCau: 40,  phut: 40,  diemToiDa: 200, diemDat: 120, phan: { "Nghe": 20, "Đọc": 20 } },
        { cap: "2",   soDe: 5, nguoiLam: "640", soCau: 60,  phut: 55,  diemToiDa: 200, diemDat: 120, phan: { "Nghe": 35, "Đọc": 25 } },
        { cap: "3",   soDe: 5, nguoiLam: "590", soCau: 80,  phut: 90,  diemToiDa: 300, diemDat: 180, phan: { "Nghe": 40, "Đọc": 30, "Viết": 10 } },
        { cap: "4",   soDe: 4, nguoiLam: "410", soCau: 100, phut: 105, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 45, "Đọc": 40, "Viết": 15 } },
        { cap: "5",   soDe: 4, nguoiLam: "300", soCau: 100, phut: 125, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 45, "Đọc": 45, "Viết": 10 } },
        { cap: "6",   soDe: 3, nguoiLam: "210", soCau: 100, phut: 140, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 45, "Đọc": 45, "Viết": 10 } },
        { cap: "7-9", soDe: 3, nguoiLam: "120", soCau: 98,  phut: 210, diemToiDa: 300, diemDat: 180, phan: { "Nghe": 40, "Đọc": 47, "Viết": 2, "Dịch": 4, "Nói": 5 } }
    ]
};

// Kết quả các đề đã làm: "phiênbản-cấp-đề" => điểm
const ketQua = {
    "hsk20-1-1": 186, "hsk20-1-2": 172, "hsk20-1-3": 158,
    "hsk20-2-1": 164, "hsk20-2-2": 110,
    "hsk20-3-1": 205
};

const chuyenNganh = [
    { ten: "Công nghệ thông tin", icon: "fa-laptop-code", mau: "blue", capDo: "HSK 3+", soDe: 8, soTu: 320,
      moTa: "Phần mềm, lập trình, mạng, dữ liệu và giao tiếp trong dự án IT.",
      tu: [["软件", "ruǎnjiàn", "phần mềm"], ["数据库", "shùjùkù", "cơ sở dữ liệu"], ["程序员", "chéngxùyuán", "lập trình viên"]] },
    { ten: "Marketing", icon: "fa-bullhorn", mau: "coral", capDo: "HSK 3+", soDe: 6, soTu: 260,
      moTa: "Thương hiệu, quảng cáo, nghiên cứu thị trường và truyền thông.",
      tu: [["市场营销", "shìchǎng yíngxiāo", "marketing"], ["品牌", "pǐnpái", "thương hiệu"], ["广告", "guǎnggào", "quảng cáo"]] },
    { ten: "Logistics", icon: "fa-truck-fast", mau: "orange", capDo: "HSK 3+", soDe: 7, soTu: 290,
      moTa: "Kho bãi, vận chuyển, chuỗi cung ứng và giao nhận hàng hóa.",
      tu: [["物流", "wùliú", "logistics"], ["仓库", "cāngkù", "kho hàng"], ["运输", "yùnshū", "vận chuyển"]] },
    { ten: "Thương mại – Xuất nhập khẩu", icon: "fa-ship", mau: "teal", capDo: "HSK 4+", soDe: 6, soTu: 310,
      moTa: "Hợp đồng, đàm phán, thủ tục hải quan và thanh toán quốc tế.",
      tu: [["贸易", "màoyì", "thương mại"], ["合同", "hétong", "hợp đồng"], ["报关", "bàoguān", "khai báo hải quan"]] },
    { ten: "Tài chính – Ngân hàng", icon: "fa-building-columns", mau: "green", capDo: "HSK 4+", soDe: 5, soTu: 280,
      moTa: "Tài khoản, tín dụng, lãi suất và nghiệp vụ ngân hàng.",
      tu: [["银行", "yínháng", "ngân hàng"], ["利率", "lìlǜ", "lãi suất"], ["贷款", "dàikuǎn", "khoản vay"]] },
    { ten: "Du lịch – Khách sạn", icon: "fa-hotel", mau: "purple", capDo: "HSK 2+", soDe: 6, soTu: 240,
      moTa: "Đặt phòng, lễ tân, hướng dẫn du lịch và phục vụ khách.",
      tu: [["旅游", "lǚyóu", "du lịch"], ["预订", "yùdìng", "đặt trước"], ["前台", "qiántái", "lễ tân"]] },
    { ten: "Y tế", icon: "fa-stethoscope", mau: "red", capDo: "HSK 4+", soDe: 4, soTu: 300,
      moTa: "Khám bệnh, triệu chứng, thuốc và giao tiếp với bệnh nhân.",
      tu: [["医院", "yīyuàn", "bệnh viện"], ["病人", "bìngrén", "bệnh nhân"], ["处方", "chǔfāng", "đơn thuốc"]] },
    { ten: "Kế toán – Kiểm toán", icon: "fa-calculator", mau: "yellow", capDo: "HSK 4+", soDe: 5, soTu: 250,
      moTa: "Hóa đơn, thuế, báo cáo tài chính và sổ sách kế toán.",
      tu: [["会计", "kuàijì", "kế toán"], ["发票", "fāpiào", "hóa đơn"], ["税", "shuì", "thuế"]] }
];

const mauCap = ["green", "teal", "blue", "purple", "orange", "coral", "red"];

let phienBan = "hsk20";
let capChon = "1";
let locDe = "tat-ca";
let deDangChon = null;

// ===== Tiện ích =====
const $ = (id) => document.getElementById(id);

function boDau(str) {
    return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "")
        .replace(/đ/g, "d").replace(/\s+/g, "").toLowerCase();
}

function thongBao(text) {
    const toast = $("toast");
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2200);
}

function layCap() {
    return capDoHSK[phienBan].find((c) => c.cap === capChon);
}

// ===== Thẻ cấp độ =====
function veCapDo() {
    const ds = capDoHSK[phienBan];
    $("levelGrid").innerHTML = ds.map((c, i) => {
        const daLam = Object.keys(ketQua).filter((k) => k.startsWith(`${phienBan}-${c.cap}-`)).length;
        const phanTram = Math.round((daLam / c.soDe) * 100);
        return `
        <button class="level-card ${mauCap[i]} ${c.cap === capChon ? "active" : ""}" data-cap="${c.cap}">
            <div class="lv-top">
                <span class="lv-name">HSK</span>
                <span class="lv-arrow"><i class="fa-solid fa-chevron-right"></i></span>
            </div>
            <span class="lv-number">${c.cap}</span>
            <div class="lv-info">
                <span><i class="fa-regular fa-file-lines"></i> ${c.soDe} đề</span>
                <span><i class="fa-solid fa-user-group"></i> ${c.nguoiLam} người đã làm</span>
            </div>
            <div class="lv-progress"><div style="width:${phanTram}%"></div></div>
            <small class="lv-done">Đã làm ${daLam}/${c.soDe} đề</small>
        </button>`;
    }).join("");

    $("levelGrid").querySelectorAll(".level-card").forEach((card) => {
        card.onclick = () => {
            capChon = card.dataset.cap;
            veCapDo();
            veDanhSachDe();
            $("examTitle").scrollIntoView({ behavior: "smooth", block: "center" });
        };
    });
}

// ===== Danh sách đề =====
function veDanhSachDe() {
    const c = layCap();
    const tenPhienBan = phienBan === "hsk20" ? "HSK 2.0" : "HSK 3.0";

    $("examTitle").innerHTML = `<i class="fa-solid fa-list-check"></i> Đề thi HSK ${c.cap} <span class="title-tag">${tenPhienBan}</span>`;
    $("examSub").textContent = `${c.soDe} đề · ${c.soCau} câu · ${c.phut} phút mỗi đề · Đạt từ ${c.diemDat}/${c.diemToiDa} điểm`;

    let html = "";
    for (let i = 1; i <= c.soDe; i++) {
        const diem = ketQua[`${phienBan}-${c.cap}-${i}`];
        const daLam = diem !== undefined;
        if (locDe === "da-lam" && !daLam) continue;
        if (locDe === "chua-lam" && daLam) continue;

        const dat = daLam && diem >= c.diemDat;
        html += `
        <div class="exam-item">
            <div class="ex-left">
                <span class="ex-no">${String(i).padStart(2, "0")}</span>
                <div>
                    <p class="ex-name">Thi thử HSK ${c.cap} - Đề ${i}</p>
                    <p class="ex-meta"><i class="fa-regular fa-clock"></i> ${c.phut} phút · ${c.soCau} câu</p>
                </div>
            </div>
            <div class="ex-right">
                ${daLam
                    ? `<span class="score ${dat ? "pass" : "fail"}">${diem}/${c.diemToiDa}</span>`
                    : `<span class="score new">Chưa làm</span>`}
                <button class="ex-btn" data-de="${i}">
                    ${daLam ? '<i class="fa-solid fa-rotate-right"></i> Làm lại' : '<i class="fa-solid fa-play"></i> Bắt đầu'}
                </button>
            </div>
        </div>`;
    }

    $("examGrid").innerHTML = html || `<p class="empty-text show">Không có đề nào trong mục này</p>`;

    $("examGrid").querySelectorAll(".ex-btn").forEach((btn) => {
        btn.onclick = () => moDeHSK(Number(btn.dataset.de));
    });
}

// ===== Chuyên ngành =====
function veChuyenNganh(tuKhoa = "") {
    const kw = boDau(tuKhoa);
    const ds = chuyenNganh.map((m, i) => ({ ...m, i })).filter((m) => !kw || boDau(m.ten + m.moTa).includes(kw));

    $("majorGrid").innerHTML = ds.map((m) => `
        <div class="major-card ${m.mau}">
            <div class="mj-top">
                <span class="mj-icon"><i class="fa-solid ${m.icon}"></i></span>
                <span class="mj-level">${m.capDo}</span>
            </div>
            <h3 class="mj-name">${m.ten}</h3>
            <p class="mj-desc">${m.moTa}</p>
            <div class="mj-words">${m.tu.map((t) => `<span>${t[0]}</span>`).join("")}</div>
            <div class="mj-bottom">
                <span><i class="fa-regular fa-file-lines"></i> ${m.soDe} đề · ${m.soTu} từ</span>
                <button class="mj-btn" data-i="${m.i}">Thi thử <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    `).join("");

    $("majorEmpty").classList.toggle("show", !ds.length);

    $("majorGrid").querySelectorAll(".mj-btn").forEach((btn) => {
        btn.onclick = () => moDeChuyenNganh(Number(btn.dataset.i));
    });
}

// ===== Popup =====
function moPopup({ icon, mau, sub, title, info, phan, tu }) {
    $("mIcon").className = "m-icon " + mau;
    $("mIcon").innerHTML = `<i class="fa-solid ${icon}"></i>`;
    $("mSub").textContent = sub;
    $("mTitle").textContent = title;
    $("mInfo").innerHTML = info.map((x) => `<div><i class="fa-solid ${x[0]}"></i><b>${x[1]}</b><small>${x[2]}</small></div>`).join("");
    $("mParts").innerHTML = Object.entries(phan).map(([ten, so]) => `
        <div class="part"><span>${ten}</span><b>${so} câu</b></div>`).join("");

    $("mWordsBox").style.display = tu ? "block" : "none";
    $("mWords").innerHTML = (tu || []).map((t) => `
        <div class="word"><span class="w-zh">${t[0]}</span><span class="w-py">${t[1]}</span><span class="w-vi">${t[2]}</span></div>`).join("");

    $("modal").classList.add("show");
}

function moDeHSK(soDe) {
    const c = layCap();
    deDangChon = `HSK ${c.cap} - Đề ${soDe}`;
    moPopup({
        icon: "fa-file-pen",
        mau: "blue",
        sub: phienBan === "hsk20" ? "HSK 2.0" : "HSK 3.0",
        title: `Thi thử HSK ${c.cap} - Đề ${soDe}`,
        info: [
            ["fa-list-ol", c.soCau, "câu hỏi"],
            ["fa-clock", c.phut, "phút"],
            ["fa-flag-checkered", c.diemDat, `điểm đạt / ${c.diemToiDa}`]
        ],
        phan: c.phan
    });
}

function moDeChuyenNganh(i) {
    const m = chuyenNganh[i];
    deDangChon = `chuyên ngành ${m.ten}`;
    moPopup({
        icon: m.icon,
        mau: m.mau,
        sub: `Chuyên ngành · ${m.capDo}`,
        title: m.ten,
        info: [
            ["fa-list-ol", 50, "câu hỏi"],
            ["fa-clock", 45, "phút"],
            ["fa-book", m.soTu, "từ chuyên ngành"]
        ],
        phan: { "Từ vựng": 20, "Đọc hiểu tình huống": 20, "Nghe hội thoại": 10 },
        tu: m.tu
    });
}

function dongPopup() {
    $("modal").classList.remove("show");
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    veCapDo();
    veDanhSachDe();
    veChuyenNganh();

    // Đổi phiên bản HSK
    document.querySelectorAll(".version-tab").forEach((tab) => {
        tab.onclick = function () {
            document.querySelectorAll(".version-tab").forEach((t) => t.classList.remove("active"));
            this.classList.add("active");
            phienBan = this.dataset.version;
            capChon = "1";
            veCapDo();
            veDanhSachDe();
        };
    });

    // Lọc đề
    document.querySelectorAll("#examFilter .chip").forEach((chip) => {
        chip.onclick = function () {
            document.querySelectorAll("#examFilter .chip").forEach((c) => c.classList.remove("active"));
            this.classList.add("active");
            locDe = this.dataset.filter;
            veDanhSachDe();
        };
    });

    // Tìm chuyên ngành
    $("majorSearch").addEventListener("input", function () {
        veChuyenNganh(this.value);
    });

    // Popup
    $("modalClose").onclick = dongPopup;
    $("btnCancel").onclick = dongPopup;
    $("modal").addEventListener("click", (e) => { if (e.target.id === "modal") dongPopup(); });
    document.addEventListener("keydown", (e) => { if (e.key === "Escape") dongPopup(); });

    $("btnStart").onclick = () => {
        dongPopup();
        thongBao(`Đang chuẩn bị đề ${deDangChon}... Chúc bạn làm bài tốt! 🍀`);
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