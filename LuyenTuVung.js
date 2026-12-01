// ===== Dữ liệu tĩnh =====
const tuVung = [
    { hanzi: "你好", pinyin: "nǐ hǎo",   nghia: "Xin chào",          loai: "Thán từ", hsk: 1, vd: ["你好，很高兴认识你。", "Nǐ hǎo, hěn gāoxìng rènshi nǐ.", "Xin chào, rất vui được biết bạn."] },
    { hanzi: "朋友", pinyin: "péngyou",  nghia: "Bạn bè",            loai: "Danh từ", hsk: 1, vd: ["他是我的好朋友。", "Tā shì wǒ de hǎo péngyou.", "Anh ấy là bạn tốt của tôi."] },
    { hanzi: "明天", pinyin: "míngtiān", nghia: "Ngày mai",          loai: "Danh từ", hsk: 1, vd: ["我们明天见！", "Wǒmen míngtiān jiàn!", "Hẹn gặp lại ngày mai nhé!"] },
    { hanzi: "什么", pinyin: "shénme",   nghia: "Cái gì",            loai: "Đại từ",  hsk: 1, vd: ["你在做什么？", "Nǐ zài zuò shénme?", "Bạn đang làm gì vậy?"] },
    { hanzi: "谢谢", pinyin: "xièxie",   nghia: "Cảm ơn",            loai: "Động từ", hsk: 1, vd: ["谢谢你的帮助！", "Xièxie nǐ de bāngzhù!", "Cảm ơn sự giúp đỡ của bạn!"] },
    { hanzi: "老师", pinyin: "lǎoshī",   nghia: "Giáo viên",         loai: "Danh từ", hsk: 1, vd: ["她是我们的老师。", "Tā shì wǒmen de lǎoshī.", "Cô ấy là giáo viên của chúng tôi."] },
    { hanzi: "喜欢", pinyin: "xǐhuan",   nghia: "Thích",             loai: "Động từ", hsk: 1, vd: ["我喜欢喝茶。", "Wǒ xǐhuan hē chá.", "Tôi thích uống trà."] },
    { hanzi: "学习", pinyin: "xuéxí",    nghia: "Học tập",           loai: "Động từ", hsk: 1, vd: ["我在学习中文。", "Wǒ zài xuéxí Zhōngwén.", "Tôi đang học tiếng Trung."] },
    { hanzi: "旅游", pinyin: "lǚyóu",    nghia: "Du lịch",           loai: "Động từ", hsk: 2, vd: ["我想去中国旅游。", "Wǒ xiǎng qù Zhōngguó lǚyóu.", "Tôi muốn đi du lịch Trung Quốc."] },
    { hanzi: "准备", pinyin: "zhǔnbèi",  nghia: "Chuẩn bị",          loai: "Động từ", hsk: 2, vd: ["你准备好了吗？", "Nǐ zhǔnbèi hǎo le ma?", "Bạn chuẩn bị xong chưa?"] },
    { hanzi: "希望", pinyin: "xīwàng",   nghia: "Hy vọng",           loai: "Động từ", hsk: 2, vd: ["我希望你快乐。", "Wǒ xīwàng nǐ kuàilè.", "Tôi mong bạn vui vẻ."] },
    { hanzi: "运动", pinyin: "yùndòng",  nghia: "Thể thao, vận động", loai: "Danh từ", hsk: 2, vd: ["我每天都运动。", "Wǒ měitiān dōu yùndòng.", "Ngày nào tôi cũng tập thể thao."] },
    { hanzi: "太阳", pinyin: "tàiyáng",  nghia: "Mặt trời",          loai: "Danh từ", hsk: 3, vd: ["今天太阳很大。", "Jīntiān tàiyáng hěn dà.", "Hôm nay nắng rất to."] },
    { hanzi: "环境", pinyin: "huánjìng", nghia: "Môi trường",        loai: "Danh từ", hsk: 3, vd: ["这里的环境很好。", "Zhèlǐ de huánjìng hěn hǎo.", "Môi trường ở đây rất tốt."] },
    { hanzi: "解决", pinyin: "jiějué",   nghia: "Giải quyết",        loai: "Động từ", hsk: 3, vd: ["这个问题很难解决。", "Zhège wèntí hěn nán jiějué.", "Vấn đề này rất khó giải quyết."] },
    { hanzi: "习惯", pinyin: "xíguàn",   nghia: "Thói quen",         loai: "Danh từ", hsk: 3, vd: ["我习惯早上喝咖啡。", "Wǒ xíguàn zǎoshang hē kāfēi.", "Tôi quen uống cà phê vào buổi sáng."] }
];

let locHsk = "tat-ca";
let danhSach = [];       // vị trí các từ đang luyện (theo bộ lọc / thứ tự)
let viTri = 0;
let trangThai = {};      // hanzi => "dung" | "sai"
let thongKe = { dung: 0, sai: 0, chuoi: 0 };
let daTraLoi = false;

// ===== Tiện ích =====
const $ = (id) => document.getElementById(id);

function thongBao(text) {
    const toast = $("toast");
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2000);
}

// "nǐ hǎo" / "ni3 hao3" / "Ni Hao" -> "nihao" ("v" được hiểu là "ü")
function chuanHoaPinyin(str) {
    return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase()
        .replace(/v/g, "u").replace(/[^a-z]/g, "");
}

function docTo(text) {
    if (!("speechSynthesis" in window)) return thongBao("Trình duyệt không hỗ trợ phát âm");
    speechSynthesis.cancel();
    const voice = new SpeechSynthesisUtterance(text);
    voice.lang = "zh-CN";
    voice.rate = 0.8;
    speechSynthesis.speak(voice);
}

function luu() {
    try { localStorage.setItem("luyenTuVung", JSON.stringify({ trangThai, thongKe })); } catch (e) {}
}

function doc() {
    try {
        const data = JSON.parse(localStorage.getItem("luyenTuVung"));
        if (data) { trangThai = data.trangThai || {}; thongKe = data.thongKe || thongKe; }
    } catch (e) {}
}

// ===== Danh sách theo bộ lọc =====
function taoDanhSach(xaoTron = false) {
    danhSach = tuVung.map((_, i) => i).filter((i) => locHsk === "tat-ca" || tuVung[i].hsk === Number(locHsk));
    if (xaoTron) danhSach.sort(() => Math.random() - 0.5);
    viTri = 0;
}

function tuHienTai() {
    return tuVung[danhSach[viTri]];
}

// ===== Hiển thị thẻ =====
function veThe() {
    const t = tuHienTai();
    daTraLoi = false;

    $("qHsk").textContent = "HSK " + t.hsk;
    $("qType").textContent = t.loai;
    $("qIndex").textContent = `${viTri + 1}/${danhSach.length}`;
    $("qHanzi").textContent = t.hanzi;
    $("qMeaning").textContent = t.nghia;

    $("answerInput").value = "";
    $("answerInput").disabled = false;
    $("answerInput").className = "";
    $("hintText").innerHTML = 'Gõ không dấu cũng được, ví dụ <b>ni hao</b> · Nhấn <kbd>Enter</kbd> để kiểm tra';
    $("resultBox").className = "result";
    $("actions").style.display = "grid";
    $("btnNext").style.display = "none";
    $("answerInput").focus();

    veLuoiTu();
}

function veThongKe() {
    $("sCorrect").textContent = thongKe.dung;
    $("sWrong").textContent = thongKe.sai;
    $("sStreak").textContent = thongKe.chuoi;
}

function veLuoiTu() {
    $("wordGrid").innerHTML = danhSach.map((iTu, i) => {
        const t = tuVung[iTu];
        const tt = trangThai[t.hanzi] || "";
        return `<button class="chip ${tt} ${i === viTri ? "active" : ""}" data-i="${i}" title="${t.nghia}">
                    <span class="chip-dot"></span>${t.hanzi}
                </button>`;
    }).join("");

    $("wordGrid").querySelectorAll(".chip").forEach((btn) => {
        btn.onclick = () => {
            viTri = Number(btn.dataset.i);
            veThe();
            window.scrollTo({ top: 0, behavior: "smooth" });
        };
    });
}

// ===== Kiểm tra =====
function kiemTra() {
    const traLoi = $("answerInput").value.trim();
    if (!traLoi) return thongBao("Bạn hãy gõ pinyin trước nhé");

    const t = tuHienTai();
    const dung = chuanHoaPinyin(traLoi) === chuanHoaPinyin(t.pinyin);

    if (dung) { thongKe.dung++; thongKe.chuoi++; }
    else { thongKe.sai++; thongKe.chuoi = 0; }
    trangThai[t.hanzi] = dung ? "dung" : "sai";

    hienKetQua(dung ? "correct" : "wrong", dung ? "Chính xác! 🎉" : `Chưa đúng, bạn gõ "${traLoi}"`);
    if (dung) docTo(t.hanzi);
}

function xemDapAn() {
    const t = tuHienTai();
    thongKe.chuoi = 0;
    trangThai[t.hanzi] = "sai";
    hienKetQua("shown", "Đáp án của từ này");
    docTo(t.hanzi);
}

function hienKetQua(lop, tieuDe) {
    const t = tuHienTai();
    daTraLoi = true;

    $("resultBox").className = "result show " + lop;
    $("rIcon").innerHTML = lop === "correct"
        ? '<i class="fa-solid fa-check"></i>'
        : lop === "wrong" ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-regular fa-eye"></i>';
    $("rTitle").textContent = tieuDe;
    $("rPinyin").textContent = t.pinyin;
    $("exZh").textContent = t.vd[0];
    $("exPy").textContent = t.vd[1];
    $("exVi").textContent = t.vd[2];

    $("answerInput").disabled = true;
    $("answerInput").className = lop === "shown" ? "" : lop;
    $("actions").style.display = "none";
    $("btnNext").style.display = "flex";
    $("btnNext").innerHTML = viTri === danhSach.length - 1
        ? 'Quay lại từ đầu <i class="fa-solid fa-rotate-right"></i>'
        : 'Từ tiếp theo <i class="fa-solid fa-arrow-right"></i>';
    $("btnNext").focus();

    luu();
    veThongKe();
    veLuoiTu();
}

function chuyenTu(buoc) {
    viTri = (viTri + buoc + danhSach.length) % danhSach.length;
    veThe();
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    doc();
    taoDanhSach();
    veThongKe();
    veThe();

    // Lọc HSK
    document.querySelectorAll(".filter[data-hsk]").forEach((btn) => {
        btn.onclick = function () {
            document.querySelectorAll(".filter[data-hsk]").forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
            locHsk = this.dataset.hsk;
            taoDanhSach();
            veThe();
        };
    });

    $("btnShuffle").onclick = () => {
        taoDanhSach(true);
        veThe();
        thongBao("Đã xáo trộn thứ tự từ 🔀");
    };

    $("btnCheck").onclick = kiemTra;
    $("btnShow").onclick = xemDapAn;
    $("btnNext").onclick = () => chuyenTu(1);
    $("btnPrev").onclick = () => chuyenTu(-1);
    $("btnNextNav").onclick = () => chuyenTu(1);
    $("btnSound").onclick = () => docTo(tuHienTai().hanzi);

    // Gợi ý: hiện chữ cái đầu của mỗi âm tiết
    $("btnHint").onclick = () => {
        const goiY = tuHienTai().pinyin.split(" ").map((am) => am[0] + "_".repeat(am.length - 1)).join(" ");
        $("hintText").innerHTML = `Gợi ý: <b>${goiY}</b>`;
    };

    // Enter: kiểm tra hoặc sang từ tiếp theo
    document.addEventListener("keydown", (e) => {
        if (e.key !== "Enter") return;
        e.preventDefault();
        daTraLoi ? chuyenTu(1) : kiemTra();
    });

    $("btnReset").onclick = () => {
        trangThai = {};
        thongKe = { dung: 0, sai: 0, chuoi: 0 };
        luu();
        taoDanhSach();
        veThongKe();
        veThe();
        thongBao("Đã đặt lại tiến độ luyện tập");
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