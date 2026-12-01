// ===== Dữ liệu tĩnh: [chữ Hán, pinyin, nghĩa, HSK] =====
const noiDung = {
    chu: [
        ["人", "rén", "người", 1], ["大", "dà", "to, lớn", 1], ["小", "xiǎo", "nhỏ", 1], ["水", "shuǐ", "nước", 1],
        ["月", "yuè", "mặt trăng, tháng", 1], ["中", "zhōng", "giữa", 1], ["好", "hǎo", "tốt", 1], ["是", "shì", "là", 1],
        ["我", "wǒ", "tôi", 1], ["你", "nǐ", "bạn", 1], ["他", "tā", "anh ấy", 1], ["书", "shū", "sách", 1],
        ["车", "chē", "xe", 1], ["天", "tiān", "trời, ngày", 1], ["学", "xué", "học", 1],
        ["日", "rì", "mặt trời, ngày", 2], ["手", "shǒu", "tay", 2], ["火", "huǒ", "lửa", 2],
        ["山", "shān", "núi", 3], ["口", "kǒu", "miệng", 3]
    ],
    tu: [
        ["你好", "nǐ hǎo", "xin chào", 1], ["朋友", "péngyou", "bạn bè", 1], ["老师", "lǎoshī", "giáo viên", 1],
        ["学生", "xuésheng", "học sinh", 1], ["明天", "míngtiān", "ngày mai", 1], ["中国", "Zhōngguó", "Trung Quốc", 1],
        ["喜欢", "xǐhuan", "thích", 1], ["谢谢", "xièxie", "cảm ơn", 1],
        ["旅游", "lǚyóu", "du lịch", 2], ["准备", "zhǔnbèi", "chuẩn bị", 2], ["希望", "xīwàng", "hy vọng", 2],
        ["运动", "yùndòng", "thể thao", 2],
        ["环境", "huánjìng", "môi trường", 3], ["解决", "jiějué", "giải quyết", 3], ["习惯", "xíguàn", "thói quen", 3],
        ["文化", "wénhuà", "văn hóa", 3]
    ],
    cau: [
        ["我是学生。", "Wǒ shì xuésheng.", "Tôi là học sinh.", 1],
        ["你叫什么名字？", "Nǐ jiào shénme míngzi?", "Bạn tên là gì?", 1],
        ["今天天气很好。", "Jīntiān tiānqì hěn hǎo.", "Hôm nay thời tiết rất đẹp.", 1],
        ["我喜欢喝茶。", "Wǒ xǐhuan hē chá.", "Tôi thích uống trà.", 1],
        ["他是我的好朋友。", "Tā shì wǒ de hǎo péngyou.", "Anh ấy là bạn tốt của tôi.", 1],
        ["我们明天见！", "Wǒmen míngtiān jiàn!", "Hẹn gặp lại ngày mai nhé!", 1],
        ["我想去中国旅游。", "Wǒ xiǎng qù Zhōngguó lǚyóu.", "Tôi muốn đi du lịch Trung Quốc.", 2],
        ["你准备好了吗？", "Nǐ zhǔnbèi hǎo le ma?", "Bạn chuẩn bị xong chưa?", 2],
        ["我每天都运动。", "Wǒ měitiān dōu yùndòng.", "Ngày nào tôi cũng tập thể thao.", 2],
        ["这里的环境很好。", "Zhèlǐ de huánjìng hěn hǎo.", "Môi trường ở đây rất tốt.", 3],
        ["这个问题很难解决。", "Zhège wèntí hěn nán jiějué.", "Vấn đề này rất khó giải quyết.", 3],
        ["我习惯早上喝咖啡。", "Wǒ xíguàn zǎoshang hē kāfēi.", "Tôi quen uống cà phê vào buổi sáng.", 3]
    ]
};

const tenCheDo = { chu: "Chữ đơn", tu: "Từ ghép", cau: "Câu" };
const tenDonVi = { chu: "chữ", tu: "từ", cau: "câu" };

let cheDo = "chu";
let kieuHoi = "pinyin";
let capDo = 1;
let soLuong = 10;

let danhSach = [];
let viTri = 0;
let ketQua = [];        // [{ muc, dung }]
let daChon = false;
let hienPinyin = false;

// ===== Tiện ích =====
const $ = (id) => document.getElementById(id);

function thongBao(text) {
    const toast = $("toast");
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => toast.classList.remove("show"), 2200);
}

function xaoTron(mang) {
    return [...mang].sort(() => Math.random() - 0.5);
}

function docTo(text) {
    if (!("speechSynthesis" in window)) return thongBao("Trình duyệt không hỗ trợ phát âm");
    speechSynthesis.cancel();
    const voice = new SpeechSynthesisUtterance(text);
    voice.lang = "zh-CN";
    voice.rate = 0.8;
    speechSynthesis.speak(voice);
}

// ===== Thiết lập =====
function khoNoiDung() {
    return noiDung[cheDo].filter((m) => m[3] <= capDo);
}

function capNhatThongTin() {
    const kho = khoNoiDung().length;
    const so = Math.min(kho, soLuong);
    $("setupInfo").innerHTML = kho < soLuong
        ? `<i class="fa-solid fa-circle-info"></i> Kho hiện có ${kho} ${tenDonVi[cheDo]}, bài sẽ gồm <b>${so} câu</b>`
        : `<i class="fa-regular fa-file-lines"></i> Bài gồm <b>${so} câu</b> · ${tenCheDo[cheDo]} · HSK ${capDo}`;
    $("btnStart").disabled = kho < 4; // cần ít nhất 4 mục để tạo đáp án
}

function hienView(ten) {
    ["idleView", "practiceView", "doneView"].forEach((id) => $(id).classList.toggle("show", id === ten));
}

// ===== Phiên luyện =====
function batDau(dsRieng = null) {
    danhSach = dsRieng || xaoTron(khoNoiDung()).slice(0, soLuong);
    viTri = 0;
    ketQua = [];
    hienView("practiceView");
    veCauHoi();
    if (window.innerWidth < 1000) $("stage").scrollIntoView({ behavior: "smooth" });
}

function taoDapAn(muc) {
    const cot = kieuHoi === "pinyin" ? 1 : 2;
    const dung = muc[cot];
    // Lấy đáp án nhiễu từ toàn bộ kho cùng chế độ
    const nhieu = xaoTron(noiDung[cheDo].filter((m) => m[cot] !== dung)).slice(0, 3).map((m) => m[cot]);
    return xaoTron([dung, ...nhieu]).map((text) => ({ text, dung: text === dung }));
}

function veCauHoi() {
    const muc = danhSach[viTri];
    daChon = false;
    hienPinyin = false;

    $("pCount").textContent = `${viTri + 1}/${danhSach.length}`;
    $("pBar").style.width = (viTri / danhSach.length) * 100 + "%";
    $("pScore").textContent = ketQua.filter((k) => k.dung).length;

    const loai = tenDonVi[cheDo];
    $("question").textContent = kieuHoi === "pinyin"
        ? `${loai[0].toUpperCase() + loai.slice(1)} này đọc là gì?`
        : `${loai[0].toUpperCase() + loai.slice(1)} này có nghĩa là gì?`;

    $("qHanzi").textContent = muc[0];
    $("qHanzi").className = "q-hanzi " + (cheDo === "cau" ? "sentence" : muc[0].length > 1 ? "word" : "");
    $("qPinyin").textContent = muc[1];
    $("qPinyin").classList.remove("show");

    // Nút hiện pinyin chỉ có khi hỏi nghĩa (hỏi cách đọc thì không được xem)
    $("btnPinyin").style.display = kieuHoi === "nghia" ? "flex" : "none";
    $("btnPinyin").innerHTML = '<i class="fa-regular fa-eye"></i> Hiện pinyin';
    $("btnSound").style.display = kieuHoi === "nghia" ? "flex" : "none";

    const dapAn = taoDapAn(muc);
    $("options").className = "options" + (kieuHoi === "nghia" && cheDo === "cau" ? " long" : "");
    $("options").innerHTML = dapAn.map((d, i) => `
        <button class="option ${kieuHoi === "pinyin" ? "py" : ""}" data-dung="${d.dung}">
            <span class="opt-key">${"ABCD"[i]}</span>
            <span class="opt-text">${d.text}</span>
        </button>`).join("");

    $("options").querySelectorAll(".option").forEach((btn) => (btn.onclick = () => chon(btn)));

    $("explain").className = "explain";
    $("btnNext").style.display = "none";
}

function chon(btn) {
    if (daChon) return;
    daChon = true;

    const muc = danhSach[viTri];
    const dung = btn.dataset.dung === "true";
    ketQua.push({ muc, dung });

    $("options").querySelectorAll(".option").forEach((b) => {
        b.disabled = true;
        if (b.dataset.dung === "true") b.classList.add("correct");
    });
    if (!dung) btn.classList.add("wrong");

    $("qPinyin").classList.add("show");
    $("pScore").textContent = ketQua.filter((k) => k.dung).length;

    $("explain").className = "explain show " + (dung ? "correct" : "wrong");
    $("exIcon").innerHTML = dung ? '<i class="fa-solid fa-check"></i>' : '<i class="fa-solid fa-xmark"></i>';
    $("exTitle").textContent = dung ? "Chính xác! 🎉" : "Chưa đúng, hãy ghi nhớ nhé";
    $("exZh").textContent = muc[0];
    $("exPy").textContent = muc[1];
    $("exVi").textContent = muc[2];

    $("btnNext").style.display = "flex";
    $("btnNext").innerHTML = viTri === danhSach.length - 1
        ? 'Xem kết quả <i class="fa-solid fa-flag-checkered"></i>'
        : 'Câu tiếp theo <i class="fa-solid fa-arrow-right"></i>';

    docTo(muc[0]);
}

function tiepTheo() {
    viTri++;
    if (viTri < danhSach.length) veCauHoi();
    else ketThuc();
}

function ketThuc() {
    const dung = ketQua.filter((k) => k.dung).length;
    const sai = ketQua.length - dung;
    const phanTram = Math.round((dung / ketQua.length) * 100);

    $("dPercent").textContent = phanTram + "%";
    $("doneRing").style.setProperty("--p", phanTram);
    $("dCorrect").textContent = dung;
    $("dWrong").textContent = sai;
    $("doneTitle").textContent = phanTram >= 80 ? "Xuất sắc! 🎉" : phanTram >= 50 ? "Làm tốt lắm!" : "Cố gắng thêm nhé!";
    $("doneText").textContent = sai
        ? `Bạn trả lời đúng ${dung}/${ketQua.length} câu. Ôn lại ${sai} mục sai để nhớ lâu hơn.`
        : "Bạn trả lời đúng tất cả, hãy thử cấp độ cao hơn!";

    const dsSai = ketQua.filter((k) => !k.dung);
    $("wrongBox").style.display = dsSai.length ? "block" : "none";
    $("btnRetryWrong").style.display = dsSai.length ? "flex" : "none";
    $("wrongList").innerHTML = dsSai.map((k) => `
        <div class="wrong-item">
            <span class="wi-zh">${k.muc[0]}</span>
            <span class="wi-py">${k.muc[1]}</span>
            <span class="wi-vi">${k.muc[2]}</span>
        </div>`).join("");

    hienView("doneView");
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    capNhatThongTin();
    hienView("idleView");

    // Gắn sự kiện cho các nhóm nút chọn 1
    function nhomNut(selector, khiChon) {
        document.querySelectorAll(selector).forEach((btn) => {
            btn.onclick = function () {
                document.querySelectorAll(selector).forEach((b) => b.classList.remove("active"));
                this.classList.add("active");
                khiChon(this);
                capNhatThongTin();
            };
        });
    }

    nhomNut(".mode", (b) => (cheDo = b.dataset.mode));
    nhomNut(".chip", (b) => (kieuHoi = b.dataset.type));
    nhomNut(".level", (b) => (capDo = Number(b.dataset.level)));
    nhomNut(".count", (b) => (soLuong = Number(b.dataset.count)));

    $("btnStart").onclick = () => batDau();
    $("btnNext").onclick = tiepTheo;
    $("btnSound").onclick = () => docTo(danhSach[viTri][0]);
    $("btnPinyin").onclick = function () {
        hienPinyin = !hienPinyin;
        $("qPinyin").classList.toggle("show", hienPinyin);
        this.innerHTML = hienPinyin
            ? '<i class="fa-regular fa-eye-slash"></i> Ẩn pinyin'
            : '<i class="fa-regular fa-eye"></i> Hiện pinyin';
    };

    $("btnBack").onclick = () => hienView("idleView");
    $("btnChange").onclick = () => {
        hienView("idleView");
        if (window.innerWidth < 1000) $("setup").scrollIntoView({ behavior: "smooth" });
    };
    $("btnAgain").onclick = () => batDau();
    $("btnRetryWrong").onclick = () => batDau(xaoTron(ketQua.filter((k) => !k.dung).map((k) => k.muc)));

    // Phím tắt: 1-4 chọn đáp án, Enter sang câu tiếp
    document.addEventListener("keydown", (e) => {
        if (!$("practiceView").classList.contains("show")) return;
        if (["1", "2", "3", "4"].includes(e.key)) {
            const btn = $("options").querySelectorAll(".option")[Number(e.key) - 1];
            if (btn) chon(btn);
        }
        if (e.key === "Enter" && daChon) { e.preventDefault(); tiepTheo(); }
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