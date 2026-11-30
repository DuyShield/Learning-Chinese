// ===== Dữ liệu tĩnh =====
const danhSachChu = [
    { hanzi: "你", pinyin: "nǐ", nghia: "bạn / anh / chị", hsk: 1, soNet: 7, boThu: "亻 (nhân đứng)",
      viDu: [{ zh: "你好", py: "nǐ hǎo", vi: "xin chào" }, { zh: "你们", py: "nǐmen", vi: "các bạn" }] },
    { hanzi: "好", pinyin: "hǎo", nghia: "tốt / hay", hsk: 1, soNet: 6, boThu: "女 (nữ)",
      viDu: [{ zh: "好人", py: "hǎorén", vi: "người tốt" }, { zh: "很好", py: "hěn hǎo", vi: "rất tốt" }] },
    { hanzi: "我", pinyin: "wǒ", nghia: "tôi / mình", hsk: 1, soNet: 7, boThu: "戈 (qua)",
      viDu: [{ zh: "我们", py: "wǒmen", vi: "chúng tôi" }, { zh: "我的", py: "wǒ de", vi: "của tôi" }] },
    { hanzi: "是", pinyin: "shì", nghia: "là / đúng", hsk: 1, soNet: 9, boThu: "日 (nhật)",
      viDu: [{ zh: "是的", py: "shì de", vi: "đúng vậy" }, { zh: "不是", py: "bú shì", vi: "không phải" }] },
    { hanzi: "人", pinyin: "rén", nghia: "người", hsk: 1, soNet: 2, boThu: "人 (nhân)",
      viDu: [{ zh: "中国人", py: "Zhōngguó rén", vi: "người Trung Quốc" }, { zh: "人们", py: "rénmen", vi: "mọi người" }] },
    { hanzi: "大", pinyin: "dà", nghia: "to / lớn", hsk: 1, soNet: 3, boThu: "大 (đại)",
      viDu: [{ zh: "大人", py: "dàrén", vi: "người lớn" }, { zh: "大学", py: "dàxué", vi: "đại học" }] },
    { hanzi: "中", pinyin: "zhōng", nghia: "giữa / trung", hsk: 1, soNet: 4, boThu: "丨 (cổn)",
      viDu: [{ zh: "中国", py: "Zhōngguó", vi: "Trung Quốc" }, { zh: "中文", py: "Zhōngwén", vi: "tiếng Trung" }] },
    { hanzi: "国", pinyin: "guó", nghia: "nước / quốc gia", hsk: 1, soNet: 8, boThu: "囗 (vi)",
      viDu: [{ zh: "国家", py: "guójiā", vi: "quốc gia" }, { zh: "外国", py: "wàiguó", vi: "nước ngoài" }] },
    { hanzi: "学", pinyin: "xué", nghia: "học", hsk: 1, soNet: 8, boThu: "子 (tử)",
      viDu: [{ zh: "学生", py: "xuésheng", vi: "học sinh" }, { zh: "学习", py: "xuéxí", vi: "học tập" }] },
    { hanzi: "生", pinyin: "shēng", nghia: "sinh / sống", hsk: 1, soNet: 5, boThu: "生 (sinh)",
      viDu: [{ zh: "生日", py: "shēngrì", vi: "sinh nhật" }, { zh: "医生", py: "yīshēng", vi: "bác sĩ" }] },
    { hanzi: "水", pinyin: "shuǐ", nghia: "nước", hsk: 1, soNet: 4, boThu: "水 (thủy)",
      viDu: [{ zh: "喝水", py: "hē shuǐ", vi: "uống nước" }, { zh: "水果", py: "shuǐguǒ", vi: "trái cây" }] },
    { hanzi: "爱", pinyin: "ài", nghia: "yêu / thích", hsk: 1, soNet: 10, boThu: "爫 (trảo)",
      viDu: [{ zh: "爱人", py: "àiren", vi: "vợ / chồng" }, { zh: "可爱", py: "kě'ài", vi: "dễ thương" }] }
];

const MUC_TIEU = 20;       // số chữ mục tiêu mỗi ngày
const DIEM_MOI_CHU = 10;   // điểm cộng mỗi chữ hoàn thành
const DA_HOC_TRUOC = 24;   // số chữ đã học từ trước (dữ liệu tĩnh)

let viTri = 0;
let daXong = [];           // danh sách chữ đã hoàn thành hôm nay
let tuKhoa = "";
let hienGoiY = false;
let writer = null;

// Dữ liệu vẽ
let canvas, ctx;
let cacNet = [];           // mỗi nét là một mảng điểm
let dangVe = false;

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
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2000);
}

function docTo(text) {
    if (!("speechSynthesis" in window)) return;
    speechSynthesis.cancel();
    const voice = new SpeechSynthesisUtterance(text);
    voice.lang = "zh-CN";
    voice.rate = 0.8;
    speechSynthesis.speak(voice);
}

// ===== Danh sách chữ =====
function veDanhSach() {
    const kw = boDau(tuKhoa);
    const list = $("charList");

    const ketQua = danhSachChu
        .map((c, i) => ({ ...c, i }))
        .filter((c) => !kw || c.hanzi.includes(tuKhoa.trim()) || boDau(c.pinyin).includes(kw) || boDau(c.nghia).includes(kw));

    $("listCount").textContent = `${danhSachChu.length} chữ`;

    if (!ketQua.length) {
        list.innerHTML = `<p class="list-empty">Không tìm thấy chữ phù hợp</p>`;
        return;
    }

    list.innerHTML = ketQua.map((c) => `
        <button class="char-item ${c.i === viTri ? "active" : ""} ${daXong.includes(c.hanzi) ? "done" : ""}" data-i="${c.i}">
            <span class="ci-hanzi">${c.hanzi}</span>
            <span class="ci-text">
                <b>${c.pinyin}</b>
                <small>${c.nghia}</small>
            </span>
            <i class="fa-solid fa-circle-check ci-check"></i>
        </button>
    `).join("");

    list.querySelectorAll(".char-item").forEach((btn) => {
        btn.onclick = () => chonChu(Number(btn.dataset.i));
    });
}

// ===== Hiển thị chữ đang luyện =====
function chonChu(i) {
    viTri = (i + danhSachChu.length) % danhSachChu.length;
    const c = danhSachChu[viTri];

    $("cHsk").textContent = "HSK " + c.hsk;
    $("cStroke").textContent = c.soNet + " nét";
    $("cIndex").textContent = `${viTri + 1}/${danhSachChu.length}`;
    $("cHanzi").textContent = c.hanzi;
    $("cPinyin").textContent = c.pinyin;
    $("cMeaning").textContent = c.nghia;
    $("hintChar").textContent = c.hanzi;

    $("cRule").innerHTML = `Quy tắc: <b>Trên → Dưới</b>, <b>Trái → Phải</b>. Chữ <b>${c.hanzi}</b> có <b>${c.soNet} nét</b>, hãy chú ý thứ tự từng nét để viết đúng chuẩn.`;

    $("cExamples").innerHTML = c.viDu.map((v) => `
        <div class="example">
            <span class="ex-zh">${v.zh}</span>
            <span class="ex-py">${v.py}</span>
            <span class="ex-vi">${v.vi}</span>
            <button class="ex-sound" data-text="${v.zh}"><i class="fa-solid fa-volume-low"></i></button>
        </div>
    `).join("");

    document.querySelectorAll(".ex-sound").forEach((b) => (b.onclick = () => docTo(b.dataset.text)));

    $("cRadical").textContent = c.boThu;
    $("cStroke2").textContent = c.soNet + " nét";
    $("cHsk2").textContent = "HSK " + c.hsk;
    $("cMeaning2").textContent = c.nghia;

    taoHoatHinh(c.hanzi);
    xoaBang();
    veDanhSach();
}

// ===== Hoạt hình thứ tự nét (thư viện Hanzi Writer) =====
function taoHoatHinh(hanzi) {
    const box = $("strokeAnim");
    box.innerHTML = "";

    if (typeof HanziWriter === "undefined") {
        box.innerHTML = `<span class="anim-fallback">${hanzi}</span>`;
        return;
    }

    writer = HanziWriter.create("strokeAnim", hanzi, {
        width: 120,
        height: 120,
        padding: 8,
        strokeColor: "#5b8def",
        radicalColor: "#f78b8b",
        outlineColor: "#e3e8f2",
        strokeAnimationSpeed: 1.2,
        delayBetweenStrokes: 250,
        showCharacter: true
    });
}

// ===== Ô luyện viết (canvas) =====
function khoiTaoCanvas() {
    canvas = $("canvas");
    ctx = canvas.getContext("2d");
    chinhKichThuoc();
    window.addEventListener("resize", chinhKichThuoc);

    canvas.addEventListener("pointerdown", batDauVe);
    canvas.addEventListener("pointermove", dangKeo);
    window.addEventListener("pointerup", ketThucVe);
}

function chinhKichThuoc() {
    const rect = canvas.getBoundingClientRect();
    const tiLe = window.devicePixelRatio || 1;
    canvas.width = rect.width * tiLe;
    canvas.height = rect.height * tiLe;
    ctx.setTransform(tiLe, 0, 0, tiLe, 0, 0);
    veLai();
}

function layDiem(e) {
    const rect = canvas.getBoundingClientRect();
    return { x: e.clientX - rect.left, y: e.clientY - rect.top };
}

function batDauVe(e) {
    e.preventDefault();
    dangVe = true;
    cacNet.push([layDiem(e)]);
    $("placeholder").style.display = "none";
}

function dangKeo(e) {
    if (!dangVe) return;
    cacNet[cacNet.length - 1].push(layDiem(e));
    veLai();
}

function ketThucVe() {
    dangVe = false;
}

function veLai() {
    const rect = canvas.getBoundingClientRect();
    ctx.clearRect(0, 0, rect.width, rect.height);
    ctx.strokeStyle = "#1e2433";
    ctx.lineWidth = Math.max(6, rect.width / 40);
    ctx.lineCap = "round";
    ctx.lineJoin = "round";

    cacNet.forEach((net) => {
        ctx.beginPath();
        net.forEach((p, i) => (i === 0 ? ctx.moveTo(p.x, p.y) : ctx.lineTo(p.x, p.y)));
        if (net.length === 1) ctx.lineTo(net[0].x + 0.1, net[0].y);
        ctx.stroke();
    });
}

function xoaBang() {
    cacNet = [];
    veLai();
    $("placeholder").style.display = "block";
}

function hoanTac() {
    cacNet.pop();
    veLai();
    if (!cacNet.length) $("placeholder").style.display = "block";
}

// ===== Nộp bài & tiến độ =====
function nopBai() {
    const c = danhSachChu[viTri];
    if (!cacNet.length) return thongBao("Bạn chưa viết gì cả ✍️");

    if (cacNet.length < c.soNet) {
        thongBao(`Chữ ${c.hanzi} có ${c.soNet} nét, bạn mới viết ${cacNet.length} nét. Thử lại nhé!`);
        return;
    }

    if (!daXong.includes(c.hanzi)) {
        daXong.push(c.hanzi);
        luuTienDo();
        thongBao(`🎉 Hoàn thành chữ ${c.hanzi}, +${DIEM_MOI_CHU} điểm`);
    } else {
        thongBao(`Bạn đã luyện xong chữ ${c.hanzi} hôm nay rồi 👍`);
    }

    veTienDo();
    veDanhSach();
}

function veTienDo() {
    const xong = daXong.length;
    const phanTram = Math.min(100, Math.round((xong / MUC_TIEU) * 100));

    $("goalText").textContent = `${xong}/${MUC_TIEU} chữ`;
    $("progressFill").style.width = phanTram + "%";
    $("progressPercent").textContent = phanTram + "%";
    $("sDone").textContent = xong;
    $("sLeft").textContent = Math.max(0, MUC_TIEU - xong);
    $("sScore").textContent = xong * DIEM_MOI_CHU;
    $("sTotal").textContent = DA_HOC_TRUOC + xong;
}

function luuTienDo() {
    try {
        localStorage.setItem("luyenViet", JSON.stringify({ ngay: new Date().toDateString(), daXong }));
    } catch (e) {}
}

function docTienDo() {
    try {
        const data = JSON.parse(localStorage.getItem("luyenViet"));
        if (data && data.ngay === new Date().toDateString()) daXong = data.daXong || [];
    } catch (e) {}
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    docTienDo();
    khoiTaoCanvas();
    chonChu(0);
    veTienDo();

    // Chuyển chữ
    $("btnPrev").onclick = () => chonChu(viTri - 1);
    $("btnNext").onclick = () => chonChu(viTri + 1);
    $("btnContinue").onclick = () => chonChu(viTri + 1);

    // Tìm kiếm
    $("searchInput").addEventListener("input", function () {
        tuKhoa = this.value;
        veDanhSach();
    });

    // Tab
    document.querySelectorAll(".tab").forEach((tab) => {
        tab.onclick = function () {
            document.querySelectorAll(".tab, .tab-panel").forEach((el) => el.classList.remove("active"));
            this.classList.add("active");
            $("tab-" + this.dataset.tab).classList.add("active");
        };
    });

    // Phát âm + hoạt hình
    $("btnSound").onclick = () => docTo(danhSachChu[viTri].hanzi);
    $("btnAnim").onclick = () => {
        if (writer) writer.animateCharacter();
        else thongBao("Không tải được hoạt hình, kiểm tra kết nối mạng");
    };

    // Công cụ vẽ
    $("btnHint").onclick = function () {
        hienGoiY = !hienGoiY;
        $("hintChar").classList.toggle("show", hienGoiY);
        this.classList.toggle("active", hienGoiY);
    };
    $("btnUndo").onclick = hoanTac;
    $("btnClear").onclick = xoaBang;
    $("btnSubmit").onclick = nopBai;

    // Phím tắt: ← → đổi chữ, Ctrl+Z hoàn tác
    document.addEventListener("keydown", (e) => {
        if (e.target.tagName === "INPUT") return;
        if (e.key === "ArrowLeft") chonChu(viTri - 1);
        if (e.key === "ArrowRight") chonChu(viTri + 1);
        if (e.ctrlKey && e.key.toLowerCase() === "z") { e.preventDefault(); hoanTac(); }
    });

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