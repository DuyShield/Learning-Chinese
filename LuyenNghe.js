// ===== Dữ liệu tĩnh =====
// tu:   [chữ Hán, pinyin, nghĩa, HSK]
// dien: [câu có chỗ trống, đáp án chữ Hán, đáp án pinyin, pinyin cả câu, nghĩa, HSK]
// chep: [câu chữ Hán, pinyin, nghĩa, HSK]
const noiDung = {
    "gia-dinh": {
        tu: [
            ["爸爸", "bàba", "bố", 1], ["妈妈", "māma", "mẹ", 1], ["朋友", "péngyou", "bạn bè", 1],
            ["哥哥", "gēge", "anh trai", 2], ["家人", "jiārén", "người nhà", 3]
        ],
        dien: [
            ["这是我的___。", "妈妈", "māma", "Zhè shì wǒ de māma.", "Đây là mẹ tôi.", 1],
            ["我家有四口___。", "人", "rén", "Wǒ jiā yǒu sì kǒu rén.", "Nhà tôi có bốn người.", 1],
            ["我和___一起去看电影。", "朋友", "péngyou", "Wǒ hé péngyou yìqǐ qù kàn diànyǐng.", "Tôi cùng bạn đi xem phim.", 2],
            ["我常常和___一起吃饭。", "家人", "jiārén", "Wǒ chángcháng hé jiārén yìqǐ chīfàn.", "Tôi thường ăn cơm cùng gia đình.", 3]
        ],
        chep: [
            ["我家有三口人。", "Wǒ jiā yǒu sān kǒu rén.", "Nhà tôi có ba người.", 1],
            ["他是我的好朋友。", "Tā shì wǒ de hǎo péngyou.", "Anh ấy là bạn thân của tôi.", 1],
            ["我哥哥是老师。", "Wǒ gēge shì lǎoshī.", "Anh trai tôi là giáo viên.", 2]
        ]
    },
    "mua-sam": {
        tu: [
            ["买", "mǎi", "mua", 1], ["钱", "qián", "tiền", 1], ["衣服", "yīfu", "quần áo", 1],
            ["商店", "shāngdiàn", "cửa hàng", 1], ["便宜", "piányi", "rẻ", 2]
        ],
        dien: [
            ["这个多少___？", "钱", "qián", "Zhège duōshao qián?", "Cái này bao nhiêu tiền?", 1],
            ["我想买一件___。", "衣服", "yīfu", "Wǒ xiǎng mǎi yí jiàn yīfu.", "Tôi muốn mua một bộ quần áo.", 1],
            ["太贵了，___一点吧。", "便宜", "piányi", "Tài guì le, piányi yìdiǎn ba.", "Đắt quá, rẻ chút đi.", 2]
        ],
        chep: [
            ["我想买苹果。", "Wǒ xiǎng mǎi píngguǒ.", "Tôi muốn mua táo.", 1],
            ["这个多少钱？", "Zhège duōshao qián?", "Cái này bao nhiêu tiền?", 1],
            ["一共三十块。", "Yígòng sānshí kuài.", "Tổng cộng ba mươi tệ.", 2]
        ]
    },
    "an-uong": {
        tu: [
            ["吃", "chī", "ăn", 1], ["米饭", "mǐfàn", "cơm", 1], ["茶", "chá", "trà", 1],
            ["好吃", "hǎochī", "ngon", 2], ["菜单", "càidān", "thực đơn", 3]
        ],
        dien: [
            ["我想喝___。", "茶", "chá", "Wǒ xiǎng hē chá.", "Tôi muốn uống trà.", 1],
            ["这个菜很___。", "好吃", "hǎochī", "Zhège cài hěn hǎochī.", "Món này rất ngon.", 2],
            ["服务员，请给我___。", "菜单", "càidān", "Fúwùyuán, qǐng gěi wǒ càidān.", "Phục vụ ơi, cho tôi thực đơn.", 3]
        ],
        chep: [
            ["我想吃米饭。", "Wǒ xiǎng chī mǐfàn.", "Tôi muốn ăn cơm.", 1],
            ["你们想吃什么？", "Nǐmen xiǎng chī shénme?", "Các bạn muốn ăn gì?", 1],
            ["来一杯茶，谢谢。", "Lái yì bēi chá, xièxie.", "Cho một cốc trà, cảm ơn.", 2]
        ]
    },
    "suc-khoe": {
        tu: [
            ["医院", "yīyuàn", "bệnh viện", 1], ["医生", "yīshēng", "bác sĩ", 1], ["身体", "shēntǐ", "cơ thể, sức khỏe", 2],
            ["药", "yào", "thuốc", 2], ["感冒", "gǎnmào", "cảm cúm", 3]
        ],
        dien: [
            ["我要去___。", "医院", "yīyuàn", "Wǒ yào qù yīyuàn.", "Tôi phải đi bệnh viện.", 1],
            ["我___不舒服。", "身体", "shēntǐ", "Wǒ shēntǐ bù shūfu.", "Tôi thấy không khỏe.", 2],
            ["我___了，头很疼。", "感冒", "gǎnmào", "Wǒ gǎnmào le, tóu hěn téng.", "Tôi bị cảm, đầu rất đau.", 3]
        ],
        chep: [
            ["我要去医院。", "Wǒ yào qù yīyuàn.", "Tôi phải đi bệnh viện.", 1],
            ["好的，谢谢医生。", "Hǎo de, xièxie yīshēng.", "Vâng, cảm ơn bác sĩ.", 1],
            ["这个药一天吃三次。", "Zhège yào yì tiān chī sān cì.", "Thuốc này ngày uống ba lần.", 2]
        ]
    }
};

const tenCheDo = { tu: "Nghe rõ từ", dien: "Điền từ vào câu", chep: "Chép cả câu" };
const NGUONG_CHEP = 80; // % giống để tính là đúng khi chép câu

let cheDo = "tu";
let capDo = 1;
let chuDe = "gia-dinh";
let tocDo = 0.9;

let danhSach = [];
let viTri = 0;
let ketQua = [];        // [{ cau, dung, phanTram, soLanNghe, xemDapAn }]
let soLanNghe = 0;
let daKiemTra = false;
let daXemDapAn = false;

// ===== Tiện ích =====
const $ = (id) => document.getElementById(id);

function thongBao(text) {
    const toast = $("toast");
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2200);
}

// Bỏ dấu câu, khoảng trắng
function boDauCau(str) {
    return str.replace(/[\s，。？！、,.?!；;：:“”"'（）()_-]/g, "");
}

// Pinyin về dạng không dấu: "nǐ hǎo" -> "nihao", gõ "v" thay "ü" cũng được
function pinyinKhongDau(str) {
    return boDauCau(str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().replace(/v/g, "u"));
}

function coChuHan(str) {
    return /[\u4e00-\u9fff]/.test(str);
}

function doGiong(a, b) {
    if (!a || !b) return 0;
    const dp = Array.from({ length: a.length + 1 }, (_, i) => [i, ...Array(b.length).fill(0)]);
    for (let j = 1; j <= b.length; j++) dp[0][j] = j;
    for (let i = 1; i <= a.length; i++) {
        for (let j = 1; j <= b.length; j++) {
            dp[i][j] = Math.min(dp[i - 1][j] + 1, dp[i][j - 1] + 1, dp[i - 1][j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
        }
    }
    return Math.max(0, Math.round((1 - dp[a.length][b.length] / Math.max(a.length, b.length)) * 100));
}

// Chuẩn hóa từng mục về một dạng chung
function layThongTin(item) {
    if (cheDo === "dien") {
        return {
            doc: item[0].replace("___", item[1]),            // câu đầy đủ để đọc
            hienThi: item[0],                               // câu có chỗ trống
            dapAnHan: item[1], dapAnPinyin: item[2],
            hanzi: item[0].replace("___", item[1]), pinyin: item[3], nghia: item[4], hsk: item[5]
        };
    }
    return { doc: item[0], dapAnHan: item[0], dapAnPinyin: item[1], hanzi: item[0], pinyin: item[1], nghia: item[2], hsk: item[3] };
}

// ===== Phát âm =====
function phatAm() {
    if (!("speechSynthesis" in window)) return thongBao("Trình duyệt không hỗ trợ phát âm");
    const tt = layThongTin(danhSach[viTri]);

    speechSynthesis.cancel();
    const voice = new SpeechSynthesisUtterance(tt.doc);
    voice.lang = "zh-CN";
    voice.rate = tocDo;
    voice.onstart = () => $("btnPlay").classList.add("playing");
    voice.onend = () => $("btnPlay").classList.remove("playing");
    speechSynthesis.speak(voice);

    soLanNghe++;
    $("playText").textContent = `Đã nghe ${soLanNghe} lần · Nhấn để nghe lại`;
}

function kiemTraGiongDoc() {
    if (!("speechSynthesis" in window)) return;
    const voices = speechSynthesis.getVoices();
    if (voices.length) $("voiceNote").style.display = voices.some((v) => v.lang.toLowerCase().startsWith("zh")) ? "none" : "flex";
}

// ===== Thiết lập =====
function locNoiDung() {
    return noiDung[chuDe][cheDo].filter((item) => layThongTin(item).hsk <= capDo);
}

function capNhatThongTin() {
    const so = locNoiDung().length;
    $("setupInfo").innerHTML = so
        ? `<i class="fa-regular fa-file-lines"></i> ${so} bài nghe phù hợp với HSK ${capDo}`
        : `<i class="fa-solid fa-triangle-exclamation"></i> Chưa có nội dung cho lựa chọn này`;
    $("btnStart").disabled = !so;
}

function hienView(ten) {
    ["idleView", "practiceView", "doneView"].forEach((id) => $(id).classList.toggle("show", id === ten));
}

// ===== Phiên luyện =====
function batDau() {
    danhSach = locNoiDung();
    if (!danhSach.length) return;
    viTri = 0;
    ketQua = [];
    hienView("practiceView");
    veMuc();
    if (window.innerWidth < 1000) $("stage").scrollIntoView({ behavior: "smooth" });
}

function veMuc() {
    const tt = layThongTin(danhSach[viTri]);
    soLanNghe = 0;
    daKiemTra = false;
    daXemDapAn = false;

    $("pCount").textContent = `${viTri + 1}/${danhSach.length}`;
    $("pBar").style.width = (viTri / danhSach.length) * 100 + "%";
    $("pTags").innerHTML = `<span>${tenCheDo[cheDo]}</span><span>${$("topicSelect").selectedOptions[0].text}</span><span>HSK ${tt.hsk}</span>`;
    $("playText").textContent = "Nhấn để nghe";

    // Câu có chỗ trống
    $("blankSentence").style.display = cheDo === "dien" ? "block" : "none";
    $("blankSentence").innerHTML = cheDo === "dien" ? tt.hienThi.replace("___", '<span class="blank">?</span>') : "";

    const goiY = {
        tu: "Gõ từ bạn nghe được",
        dien: "Gõ từ còn thiếu trong câu",
        chep: "Chép lại cả câu bạn nghe được"
    };
    $("answerInput").value = "";
    $("answerInput").disabled = false;
    $("answerInput").className = "";
    $("answerInput").placeholder = goiY[cheDo] + " (chữ Hán hoặc pinyin)...";
    $("resultBox").className = "result";
    $("btnShow").disabled = false;
    $("btnCheck").innerHTML = '<i class="fa-solid fa-check"></i> Kiểm tra';

    $("answerInput").focus();
    setTimeout(phatAm, 400); // Tự phát lần đầu
}

function kiemTra() {
    const tt = layThongTin(danhSach[viTri]);
    const traLoi = $("answerInput").value.trim();
    if (!traLoi) return thongBao("Bạn hãy nhập câu trả lời trước nhé");

    let phanTram;
    if (cheDo === "chep") {
        phanTram = coChuHan(traLoi)
            ? doGiong(boDauCau(tt.dapAnHan), boDauCau(traLoi))
            : doGiong(pinyinKhongDau(tt.dapAnPinyin), pinyinKhongDau(traLoi));
    } else {
        const dung = boDauCau(traLoi) === boDauCau(tt.dapAnHan) || pinyinKhongDau(traLoi) === pinyinKhongDau(tt.dapAnPinyin);
        phanTram = dung ? 100 : 0;
    }

    const dung = cheDo === "chep" ? phanTram >= NGUONG_CHEP : phanTram === 100;
    hienKetQua(dung, phanTram, traLoi);
}

function hienDapAn() {
    daXemDapAn = true;
    hienKetQua(false, 0, null);
}

function hienKetQua(dung, phanTram, traLoi) {
    const tt = layThongTin(danhSach[viTri]);
    daKiemTra = true;

    ketQua[viTri] = { cau: tt, dung, phanTram, soLanNghe, xemDapAn: daXemDapAn };

    let lop = dung ? "correct" : "wrong";
    let tieuDe = dung ? "Chính xác! 🎉" : "Chưa đúng rồi";
    if (daXemDapAn) { lop = "shown"; tieuDe = "Đáp án"; }
    if (cheDo === "chep" && traLoi) tieuDe += ` · Giống ${phanTram}%`;

    $("resultBox").className = "result show " + lop;
    $("rIcon").innerHTML = daXemDapAn
        ? '<i class="fa-regular fa-eye"></i>'
        : dung ? '<i class="fa-solid fa-check"></i>' : '<i class="fa-solid fa-xmark"></i>';
    $("rTitle").textContent = tieuDe;
    $("rHanzi").textContent = tt.hanzi;
    $("rPinyin").textContent = tt.pinyin;
    $("rMeaning").textContent = tt.nghia;
    $("rYours").innerHTML = traLoi ? `Bạn trả lời: <b>${traLoi.replace(/</g, "&lt;")}</b>` : "";

    $("answerInput").disabled = true;
    $("answerInput").className = daXemDapAn ? "" : lop;
    $("btnShow").disabled = true;
    $("btnCheck").innerHTML = viTri === danhSach.length - 1
        ? 'Xem kết quả <i class="fa-solid fa-flag-checkered"></i>'
        : 'Tiếp theo <i class="fa-solid fa-arrow-right"></i>';
}

function tiepTheo() {
    viTri++;
    if (viTri < danhSach.length) veMuc();
    else ketThuc();
}

function ketThuc() {
    speechSynthesis.cancel();
    const dung = ketQua.filter((k) => k.dung).length;
    const chinhXac = Math.round(ketQua.reduce((s, k) => s + k.phanTram, 0) / ketQua.length);
    const tbNghe = (ketQua.reduce((s, k) => s + k.soLanNghe, 0) / ketQua.length).toFixed(1);

    $("dCorrect").textContent = `${dung}/${ketQua.length}`;
    $("dPercent").textContent = chinhXac + "%";
    $("dPlays").textContent = tbNghe.replace(".", ",");
    $("doneText").textContent = dung === ketQua.length
        ? "Tuyệt vời, bạn nghe đúng tất cả! Hãy thử cấp độ cao hơn."
        : "Nghe lại các câu sai thêm vài lần để quen tai nhé.";

    $("doneList").innerHTML = ketQua.map((k, i) => {
        const lop = k.xemDapAn ? "shown" : k.dung ? "correct" : "wrong";
        const nhan = k.xemDapAn ? "Xem đáp án" : k.dung ? "Đúng" : "Sai";
        return `
        <div class="done-item">
            <div class="di-text">
                <span class="di-zh">${k.cau.hanzi}</span>
                <span class="di-py">${k.cau.pinyin}</span>
            </div>
            <button class="di-play" data-i="${i}" title="Nghe lại"><i class="fa-solid fa-volume-high"></i></button>
            <span class="di-tag ${lop}">${nhan}</span>
        </div>`;
    }).join("");

    $("doneList").querySelectorAll(".di-play").forEach((btn) => {
        btn.onclick = () => {
            speechSynthesis.cancel();
            const v = new SpeechSynthesisUtterance(ketQua[btn.dataset.i].cau.hanzi);
            v.lang = "zh-CN";
            v.rate = tocDo;
            speechSynthesis.speak(v);
        };
    });

    hienView("doneView");
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    capNhatThongTin();
    hienView("idleView");

    if ("speechSynthesis" in window) {
        kiemTraGiongDoc();
        speechSynthesis.onvoiceschanged = kiemTraGiongDoc;
    }

    document.querySelectorAll(".mode").forEach((btn) => {
        btn.onclick = function () {
            document.querySelectorAll(".mode").forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
            cheDo = this.dataset.mode;
            capNhatThongTin();
        };
    });

    document.querySelectorAll(".level").forEach((btn) => {
        btn.onclick = function () {
            document.querySelectorAll(".level").forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
            capDo = Number(this.dataset.level);
            capNhatThongTin();
        };
    });

    $("topicSelect").onchange = function () {
        chuDe = this.value;
        capNhatThongTin();
    };

    // Tốc độ đọc
    document.querySelectorAll(".speed-btn").forEach((btn) => {
        btn.onclick = function () {
            document.querySelectorAll(".speed-btn").forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
            tocDo = Number(this.dataset.speed);
        };
    });

    $("btnStart").onclick = batDau;
    $("btnPlay").onclick = phatAm;
    $("btnShow").onclick = hienDapAn;
    $("btnCheck").onclick = () => (daKiemTra ? tiepTheo() : kiemTra());

    // Enter: kiểm tra / sang câu tiếp · Ctrl + Space: nghe lại
    document.addEventListener("keydown", (e) => {
        if (!$("practiceView").classList.contains("show")) return;
        if (e.key === "Enter") { e.preventDefault(); daKiemTra ? tiepTheo() : kiemTra(); }
        if (e.ctrlKey && e.code === "Space") { e.preventDefault(); phatAm(); }
    });

    $("btnBack").onclick = () => { speechSynthesis.cancel(); hienView("idleView"); };
    $("btnChange").onclick = () => {
        hienView("idleView");
        if (window.innerWidth < 1000) $("setup").scrollIntoView({ behavior: "smooth" });
    };
    $("btnAgain").onclick = batDau;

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