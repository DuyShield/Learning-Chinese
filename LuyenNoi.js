// ===== Dữ liệu tĩnh =====
// Mỗi mục: [chữ Hán, pinyin, nghĩa, cấp HSK]
// Hội thoại: { a: [câu người A...], b: [câu bạn cần nói...] }
const noiDung = {
    "gia-dinh": {
        "tu-vung": [
            ["爸爸", "bàba", "bố", 1], ["妈妈", "māma", "mẹ", 1], ["朋友", "péngyou", "bạn bè", 1],
            ["哥哥", "gēge", "anh trai", 2], ["家人", "jiārén", "người nhà", 3]
        ],
        "cau": [
            ["这是我的妈妈。", "Zhè shì wǒ de māma.", "Đây là mẹ tôi.", 1],
            ["我家有四口人。", "Wǒ jiā yǒu sì kǒu rén.", "Nhà tôi có bốn người.", 1],
            ["我和朋友一起去看电影。", "Wǒ hé péngyou yìqǐ qù kàn diànyǐng.", "Tôi cùng bạn đi xem phim.", 2]
        ],
        "hoi-thoai": [
            { a: ["你家有几口人？", "Nǐ jiā yǒu jǐ kǒu rén?", "Nhà bạn có mấy người?"], b: ["我家有三口人。", "Wǒ jiā yǒu sān kǒu rén.", "Nhà tôi có ba người.", 1] },
            { a: ["他是谁？", "Tā shì shéi?", "Anh ấy là ai?"], b: ["他是我的好朋友。", "Tā shì wǒ de hǎo péngyou.", "Anh ấy là bạn thân của tôi.", 1] },
            { a: ["你周末做什么？", "Nǐ zhōumò zuò shénme?", "Cuối tuần bạn làm gì?"], b: ["我常常和家人一起吃饭。", "Wǒ chángcháng hé jiārén yìqǐ chīfàn.", "Tôi thường ăn cơm cùng gia đình.", 3] }
        ]
    },
    "mua-sam": {
        "tu-vung": [
            ["买", "mǎi", "mua", 1], ["钱", "qián", "tiền", 1], ["衣服", "yīfu", "quần áo", 1],
            ["商店", "shāngdiàn", "cửa hàng", 1], ["便宜", "piányi", "rẻ", 2]
        ],
        "cau": [
            ["这个多少钱？", "Zhège duōshao qián?", "Cái này bao nhiêu tiền?", 1],
            ["我想买一件衣服。", "Wǒ xiǎng mǎi yí jiàn yīfu.", "Tôi muốn mua một bộ quần áo.", 1],
            ["太贵了，便宜一点吧。", "Tài guì le, piányi yìdiǎn ba.", "Đắt quá, rẻ chút đi.", 2]
        ],
        "hoi-thoai": [
            { a: ["您要买什么？", "Nín yào mǎi shénme?", "Quý khách muốn mua gì?"], b: ["我想买苹果。", "Wǒ xiǎng mǎi píngguǒ.", "Tôi muốn mua táo.", 1] },
            { a: ["一共三十块。", "Yígòng sānshí kuài.", "Tổng cộng ba mươi tệ."], b: ["可以用手机支付吗？", "Kěyǐ yòng shǒujī zhīfù ma?", "Có thể trả bằng điện thoại không?", 3] }
        ]
    },
    "an-uong": {
        "tu-vung": [
            ["吃", "chī", "ăn", 1], ["米饭", "mǐfàn", "cơm", 1], ["茶", "chá", "trà", 1],
            ["好吃", "hǎochī", "ngon", 2], ["菜单", "càidān", "thực đơn", 3]
        ],
        "cau": [
            ["我想喝茶。", "Wǒ xiǎng hē chá.", "Tôi muốn uống trà.", 1],
            ["这个菜很好吃。", "Zhège cài hěn hǎochī.", "Món này rất ngon.", 2],
            ["服务员，请给我菜单。", "Fúwùyuán, qǐng gěi wǒ càidān.", "Phục vụ ơi, cho tôi thực đơn.", 3]
        ],
        "hoi-thoai": [
            { a: ["你们想吃什么？", "Nǐmen xiǎng chī shénme?", "Các bạn muốn ăn gì?"], b: ["我们要两碗米饭。", "Wǒmen yào liǎng wǎn mǐfàn.", "Chúng tôi lấy hai bát cơm.", 2] },
            { a: ["要喝点儿什么？", "Yào hē diǎnr shénme?", "Bạn muốn uống gì không?"], b: ["来一杯茶，谢谢。", "Lái yì bēi chá, xièxie.", "Cho một cốc trà, cảm ơn.", 2] }
        ]
    },
    "suc-khoe": {
        "tu-vung": [
            ["医院", "yīyuàn", "bệnh viện", 1], ["医生", "yīshēng", "bác sĩ", 1], ["身体", "shēntǐ", "cơ thể, sức khỏe", 2],
            ["药", "yào", "thuốc", 2], ["感冒", "gǎnmào", "cảm cúm", 3]
        ],
        "cau": [
            ["我要去医院。", "Wǒ yào qù yīyuàn.", "Tôi phải đi bệnh viện.", 1],
            ["我身体不舒服。", "Wǒ shēntǐ bù shūfu.", "Tôi thấy không khỏe.", 2],
            ["我感冒了，头很疼。", "Wǒ gǎnmào le, tóu hěn téng.", "Tôi bị cảm, đầu rất đau.", 3]
        ],
        "hoi-thoai": [
            { a: ["你哪儿不舒服？", "Nǐ nǎr bù shūfu?", "Bạn khó chịu ở đâu?"], b: ["我头疼，还有点儿发烧。", "Wǒ tóu téng, hái yǒudiǎnr fāshāo.", "Tôi đau đầu, còn hơi sốt.", 3] },
            { a: ["这个药一天吃三次。", "Zhège yào yì tiān chī sān cì.", "Thuốc này ngày uống ba lần."], b: ["好的，谢谢医生。", "Hǎo de, xièxie yīshēng.", "Vâng, cảm ơn bác sĩ.", 1] }
        ]
    }
};

const tenCheDo = { "tu-vung": "Đọc từ vựng", "cau": "Đọc theo câu", "hoi-thoai": "Hội thoại" };

let cheDo = "tu-vung";
let capDo = 1;
let chuDe = "gia-dinh";

let danhSach = [];       // các mục của phiên hiện tại
let viTri = 0;
let ketQua = [];         // [{ muc, diem, noi }] diem = null nếu bỏ qua
let diemLuotNay = null;
let anPinyin = false;

// Nhận dạng giọng nói (Chrome / Edge hỗ trợ)
const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
let nhanDang = null;
let dangGhi = false;

// ===== Tiện ích =====
const $ = (id) => document.getElementById(id);

function thongBao(text) {
    const toast = $("toast");
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2200);
}

function docTo(text, toc = 0.8) {
    if (!("speechSynthesis" in window)) return thongBao("Trình duyệt không hỗ trợ phát âm");
    speechSynthesis.cancel();
    const voice = new SpeechSynthesisUtterance(text);
    voice.lang = "zh-CN";
    voice.rate = toc;
    speechSynthesis.speak(voice);
}

// Bỏ dấu câu, khoảng trắng để so sánh chữ Hán
function chuanHoa(str) {
    return str.replace(/[\s，。？！、,.?!；;：:“”"'（）()]/g, "");
}

// Độ giống nhau giữa 2 chuỗi (khoảng cách Levenshtein)
function chamDiem(mau, noi) {
    const a = chuanHoa(mau), b = chuanHoa(noi);
    if (!b) return 0;
    const dp = Array.from({ length: a.length + 1 }, (_, i) => [i, ...Array(b.length).fill(0)]);
    for (let j = 1; j <= b.length; j++) dp[0][j] = j;
    for (let i = 1; i <= a.length; i++) {
        for (let j = 1; j <= b.length; j++) {
            dp[i][j] = Math.min(dp[i - 1][j] + 1, dp[i][j - 1] + 1, dp[i - 1][j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
        }
    }
    return Math.max(0, Math.round((1 - dp[a.length][b.length] / Math.max(a.length, b.length)) * 100));
}

// Mục cần nói (chế độ hội thoại lấy câu của người B)
function layMuc(item) {
    return cheDo === "hoi-thoai" ? item.b : item;
}

// ===== Thiết lập =====
function locNoiDung() {
    return noiDung[chuDe][cheDo].filter((item) => layMuc(item)[3] <= capDo);
}

function capNhatThongTin() {
    const so = locNoiDung().length;
    $("setupInfo").innerHTML = so
        ? `<i class="fa-regular fa-file-lines"></i> ${so} mục luyện tập phù hợp với HSK ${capDo}`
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
    $("demoNote").style.display = SR ? "none" : "flex";
    veMuc();

    // Trên điện thoại cuộn xuống khu luyện tập
    if (window.innerWidth < 1000) $("stage").scrollIntoView({ behavior: "smooth" });
}

function veMuc() {
    dungGhi();
    diemLuotNay = null;

    const item = danhSach[viTri];
    const [hanzi, pinyin, nghia, hsk] = layMuc(item);
    const tenChuDe = $("topicSelect").selectedOptions[0].text;

    $("pCount").textContent = `${viTri + 1}/${danhSach.length}`;
    $("pBar").style.width = (viTri / danhSach.length) * 100 + "%";
    $("pTags").innerHTML = `<span>${tenCheDo[cheDo]}</span><span>${tenChuDe}</span><span>HSK ${hsk}</span>`;

    const laHoiThoai = cheDo === "hoi-thoai";
    $("dialogBox").style.display = laHoiThoai ? "flex" : "none";
    $("yourTurn").style.display = laHoiThoai ? "flex" : "none";
    if (laHoiThoai) {
        $("dZh").textContent = item.a[0];
        $("dPy").textContent = item.a[1];
        $("dVi").textContent = item.a[2];
        setTimeout(() => docTo(item.a[0]), 300); // Tự đọc câu của người A
    }

    $("tHanzi").textContent = hanzi;
    $("tHanzi").classList.toggle("long", hanzi.length > 4);
    $("tPinyin").textContent = pinyin;
    $("tMeaning").textContent = nghia;
    $("tPinyin").classList.toggle("hidden", anPinyin);

    $("feedback").classList.remove("show");
    $("micStatus").textContent = "Nhấn nút để bắt đầu ghi âm";
    $("btnNext").innerHTML = viTri === danhSach.length - 1
        ? 'Xem kết quả <i class="fa-solid fa-flag-checkered"></i>'
        : 'Tiếp theo <i class="fa-solid fa-arrow-right"></i>';
}

// ===== Ghi âm =====
function batDauGhi() {
    if (dangGhi) return dungGhi();

    dangGhi = true;
    $("btnMic").classList.add("recording");
    $("btnMic").innerHTML = '<i class="fa-solid fa-stop"></i>';
    $("micStatus").textContent = "Đang nghe... hãy nói rõ ràng";
    $("feedback").classList.remove("show");

    const mau = layMuc(danhSach[viTri])[0];

    if (!SR) {
        // Chế độ mô phỏng: giả lập kết quả sau 2,5 giây
        setTimeout(() => {
            if (!dangGhi) return;
            dungGhi();
            hienKetQua(mau, 70 + Math.floor(Math.random() * 31));
        }, 2500);
        return;
    }

    nhanDang = new SR();
    nhanDang.lang = "zh-CN";
    nhanDang.interimResults = false;
    nhanDang.maxAlternatives = 1;

    nhanDang.onresult = (e) => {
        const noi = e.results[0][0].transcript;
        hienKetQua(noi, chamDiem(mau, noi));
    };
    nhanDang.onerror = (e) => {
        const loi = {
            "no-speech": "Không nghe thấy giọng nói, hãy thử lại",
            "not-allowed": "Bạn cần cho phép trình duyệt dùng micro",
            "audio-capture": "Không tìm thấy micro"
        };
        thongBao(loi[e.error] || "Có lỗi khi ghi âm, hãy thử lại");
    };
    nhanDang.onend = () => dungGhi();
    nhanDang.start();
}

function dungGhi() {
    if (nhanDang) { try { nhanDang.stop(); } catch (e) {} nhanDang = null; }
    dangGhi = false;
    $("btnMic").classList.remove("recording");
    $("btnMic").innerHTML = '<i class="fa-solid fa-microphone"></i>';
    if (diemLuotNay === null) $("micStatus").textContent = "Nhấn nút để bắt đầu ghi âm";
}

function hienKetQua(noi, diem) {
    diemLuotNay = diem;

    let muc = "low", tieuDe = "Cần luyện thêm, nghe mẫu rồi thử lại nhé!";
    if (diem >= 85) { muc = "high"; tieuDe = "Xuất sắc! Phát âm rất chuẩn 🎉"; }
    else if (diem >= 60) { muc = "mid"; tieuDe = "Khá tốt! Chú ý thêm thanh điệu nhé"; }

    $("scoreNum").textContent = diem;
    $("scoreCircle").className = "score-circle " + muc;
    $("fbTitle").textContent = tieuDe;
    $("fbHeard").textContent = noi;
    $("feedback").classList.add("show");
    $("micStatus").textContent = "Bấm micro để nói lại hoặc chuyển sang mục tiếp theo";
}

function chuyenTiep(boQua = false) {
    ketQua[viTri] = { muc: layMuc(danhSach[viTri]), diem: boQua ? null : diemLuotNay };
    if (!boQua && diemLuotNay === null) {
        thongBao("Bạn chưa ghi âm, mục này được tính là bỏ qua");
    }

    viTri++;
    if (viTri < danhSach.length) veMuc();
    else ketThuc();
}

function ketThuc() {
    dungGhi();
    const coDiem = ketQua.filter((k) => k.diem !== null);
    const tb = coDiem.length ? Math.round(coDiem.reduce((s, k) => s + k.diem, 0) / coDiem.length) : 0;
    const dat = coDiem.filter((k) => k.diem >= 60).length;

    $("dAvg").textContent = tb;
    $("dGood").textContent = `${dat}/${ketQua.length}`;
    $("dSkip").textContent = ketQua.length - coDiem.length;
    $("doneText").textContent = tb >= 85
        ? "Phát âm của bạn rất tốt, hãy thử cấp độ cao hơn!"
        : "Luyện thêm vài lượt nữa để phát âm tự nhiên hơn nhé.";

    $("doneList").innerHTML = ketQua.map((k) => {
        const lop = k.diem === null ? "skip" : k.diem >= 85 ? "high" : k.diem >= 60 ? "mid" : "low";
        return `
        <div class="done-item">
            <span class="di-zh">${k.muc[0]}</span>
            <span class="di-py">${k.muc[1]}</span>
            <span class="di-score ${lop}">${k.diem === null ? "Bỏ qua" : k.diem + " điểm"}</span>
        </div>`;
    }).join("");

    hienView("doneView");
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    capNhatThongTin();
    hienView("idleView");

    // Chọn chế độ
    document.querySelectorAll(".mode").forEach((btn) => {
        btn.onclick = function () {
            document.querySelectorAll(".mode").forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
            cheDo = this.dataset.mode;
            capNhatThongTin();
        };
    });

    // Chọn cấp độ
    document.querySelectorAll(".level").forEach((btn) => {
        btn.onclick = function () {
            document.querySelectorAll(".level").forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
            capDo = Number(this.dataset.level);
            capNhatThongTin();
        };
    });

    // Chọn chủ đề
    $("topicSelect").onchange = function () {
        chuDe = this.value;
        capNhatThongTin();
    };

    $("btnStart").onclick = batDau;
    $("btnMic").onclick = batDauGhi;
    $("btnListen").onclick = () => docTo(layMuc(danhSach[viTri])[0]);
    $("btnDialogSound").onclick = () => docTo(danhSach[viTri].a[0]);
    $("btnRetry").onclick = () => { $("feedback").classList.remove("show"); diemLuotNay = null; batDauGhi(); };
    $("btnSkip").onclick = () => chuyenTiep(true);
    $("btnNext").onclick = () => chuyenTiep(false);

    $("btnPinyin").onclick = function () {
        anPinyin = !anPinyin;
        $("tPinyin").classList.toggle("hidden", anPinyin);
        this.innerHTML = anPinyin
            ? '<i class="fa-regular fa-eye-slash"></i> Hiện pinyin'
            : '<i class="fa-regular fa-eye"></i> Ẩn pinyin';
    };

    $("btnBack").onclick = () => { dungGhi(); hienView("idleView"); };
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