// ===== Dữ liệu tĩnh =====
// Mỗi bộ thẻ: nhom (nhóm), loc (bộ lọc con), the: [chữ Hán, pinyin, nghĩa]
const boThe = [
    // ----- Theo HSK -----
    { id: "hsk20-1", nhom: "hsk", loc: "hsk20", ten: "Bộ ôn tập HSK 1", nhan: "HSK 2.0", icon: "fa-seedling", mau: "green",
      the: [["你好", "nǐ hǎo", "xin chào"], ["谢谢", "xièxie", "cảm ơn"], ["再见", "zàijiàn", "tạm biệt"],
            ["老师", "lǎoshī", "giáo viên"], ["学生", "xuésheng", "học sinh"], ["朋友", "péngyou", "bạn bè"]] },
    { id: "hsk20-2", nhom: "hsk", loc: "hsk20", ten: "Bộ ôn tập HSK 2", nhan: "HSK 2.0", icon: "fa-leaf", mau: "teal",
      the: [["旅游", "lǚyóu", "du lịch"], ["准备", "zhǔnbèi", "chuẩn bị"], ["已经", "yǐjīng", "đã"],
            ["希望", "xīwàng", "hy vọng"], ["介绍", "jièshào", "giới thiệu"], ["运动", "yùndòng", "thể thao"]] },
    { id: "hsk20-3", nhom: "hsk", loc: "hsk20", ten: "Bộ ôn tập HSK 3", nhan: "HSK 2.0", icon: "fa-tree", mau: "blue",
      the: [["环境", "huánjìng", "môi trường"], ["解决", "jiějué", "giải quyết"], ["选择", "xuǎnzé", "lựa chọn"],
            ["习惯", "xíguàn", "thói quen"], ["文化", "wénhuà", "văn hóa"], ["关心", "guānxīn", "quan tâm"]] },
    { id: "hsk30-1", nhom: "hsk", loc: "hsk30", ten: "Bộ ôn tập HSK 1", nhan: "HSK 3.0", icon: "fa-seedling", mau: "green",
      the: [["中文", "Zhōngwén", "tiếng Trung"], ["喜欢", "xǐhuan", "thích"], ["家", "jiā", "nhà"],
            ["吃饭", "chīfàn", "ăn cơm"], ["喝", "hē", "uống"], ["看", "kàn", "xem, nhìn"]] },
    { id: "hsk30-2", nhom: "hsk", loc: "hsk30", ten: "Bộ ôn tập HSK 2", nhan: "HSK 3.0", icon: "fa-leaf", mau: "teal",
      the: [["帮助", "bāngzhù", "giúp đỡ"], ["生日", "shēngrì", "sinh nhật"], ["觉得", "juéde", "cảm thấy"],
            ["快乐", "kuàilè", "vui vẻ"], ["休息", "xiūxi", "nghỉ ngơi"], ["意思", "yìsi", "ý nghĩa"]] },
    { id: "hsk30-3", nhom: "hsk", loc: "hsk30", ten: "Bộ ôn tập HSK 3", nhan: "HSK 3.0", icon: "fa-tree", mau: "blue",
      the: [["认真", "rènzhēn", "nghiêm túc"], ["机会", "jīhuì", "cơ hội"], ["重要", "zhòngyào", "quan trọng"],
            ["简单", "jiǎndān", "đơn giản"], ["提高", "tígāo", "nâng cao"], ["努力", "nǔlì", "nỗ lực"]] },

    // ----- Từ điển của tôi -----
    { id: "td-luu", nhom: "tu-dien", loc: "luu", ten: "Từ đã lưu", nhan: "Yêu thích", icon: "fa-star", mau: "yellow",
      the: [["朋友", "péngyou", "bạn bè"], ["明天", "míngtiān", "ngày mai"], ["什么", "shénme", "cái gì"],
            ["太阳", "tàiyáng", "mặt trời"], ["学习", "xuéxí", "học tập"]] },
    { id: "td-gan-day", nhom: "tu-dien", loc: "gan-day", ten: "Từ tra gần đây", nhan: "Lịch sử tra", icon: "fa-clock-rotate-left", mau: "purple",
      the: [["你好", "nǐ hǎo", "xin chào"], ["谢谢", "xièxie", "cảm ơn"], ["喜欢", "xǐhuan", "thích"], ["老师", "lǎoshī", "giáo viên"]] },

    // ----- Chuyên ngành -----
    { id: "cn-it", nhom: "chuyen-nganh", loc: "tat-ca", ten: "Công nghệ thông tin", nhan: "HSK 3+", icon: "fa-laptop-code", mau: "blue",
      the: [["软件", "ruǎnjiàn", "phần mềm"], ["数据库", "shùjùkù", "cơ sở dữ liệu"], ["程序员", "chéngxùyuán", "lập trình viên"],
            ["网络", "wǎngluò", "mạng"], ["服务器", "fúwùqì", "máy chủ"], ["代码", "dàimǎ", "mã nguồn"]] },
    { id: "cn-mkt", nhom: "chuyen-nganh", loc: "tat-ca", ten: "Marketing", nhan: "HSK 3+", icon: "fa-bullhorn", mau: "coral",
      the: [["市场营销", "shìchǎng yíngxiāo", "marketing"], ["品牌", "pǐnpái", "thương hiệu"], ["广告", "guǎnggào", "quảng cáo"],
            ["客户", "kèhù", "khách hàng"], ["促销", "cùxiāo", "khuyến mãi"]] },
    { id: "cn-log", nhom: "chuyen-nganh", loc: "tat-ca", ten: "Logistics", nhan: "HSK 3+", icon: "fa-truck-fast", mau: "orange",
      the: [["物流", "wùliú", "logistics"], ["仓库", "cāngkù", "kho hàng"], ["运输", "yùnshū", "vận chuyển"],
            ["快递", "kuàidì", "chuyển phát nhanh"], ["供应链", "gōngyìngliàn", "chuỗi cung ứng"]] },
    { id: "cn-dl", nhom: "chuyen-nganh", loc: "tat-ca", ten: "Du lịch – Khách sạn", nhan: "HSK 2+", icon: "fa-hotel", mau: "purple",
      the: [["旅游", "lǚyóu", "du lịch"], ["预订", "yùdìng", "đặt trước"], ["前台", "qiántái", "lễ tân"],
            ["护照", "hùzhào", "hộ chiếu"], ["导游", "dǎoyóu", "hướng dẫn viên"]] },

    // ----- Theo trình độ -----
    { id: "td-so1", nhom: "trinh-do", loc: "so-cap", ten: "Chào hỏi & giới thiệu", nhan: "Sơ cấp", icon: "fa-hand", mau: "green",
      the: [["你好", "nǐ hǎo", "xin chào"], ["我叫", "wǒ jiào", "tôi tên là"], ["认识", "rènshi", "quen biết"], ["高兴", "gāoxìng", "vui mừng"]] },
    { id: "td-so2", nhom: "trinh-do", loc: "so-cap", ten: "Số đếm & thời gian", nhan: "Sơ cấp", icon: "fa-clock", mau: "teal",
      the: [["一", "yī", "một"], ["十", "shí", "mười"], ["今天", "jīntiān", "hôm nay"], ["点", "diǎn", "giờ"]] },
    { id: "td-trung", nhom: "trinh-do", loc: "trung-cap", ten: "Giao tiếp công sở", nhan: "Trung cấp", icon: "fa-building", mau: "blue",
      the: [["会议", "huìyì", "cuộc họp"], ["同事", "tóngshì", "đồng nghiệp"], ["安排", "ānpái", "sắp xếp"], ["报告", "bàogào", "báo cáo"]] },
    { id: "td-cao", nhom: "trinh-do", loc: "cao-cap", ten: "Thành ngữ thông dụng", nhan: "Cao cấp", icon: "fa-scroll", mau: "red",
      the: [["一举两得", "yì jǔ liǎng dé", "một công đôi việc"], ["半途而废", "bàn tú ér fèi", "bỏ dở giữa chừng"],
            ["入乡随俗", "rù xiāng suí sú", "nhập gia tùy tục"], ["画蛇添足", "huà shé tiān zú", "vẽ rắn thêm chân"]] }
];

// Bộ lọc con của từng nhóm
const boLoc = {
    "hsk":          { tieuDe: "Bộ ôn tập HSK", ds: [["hsk20", "HSK 2.0"], ["hsk30", "HSK 3.0 (mới)"]] },
    "tu-dien":      { tieuDe: "Từ điển của tôi", ds: [["tat-ca", "Tất cả"], ["luu", "Đã lưu"], ["gan-day", "Tra gần đây"]] },
    "chuyen-nganh": { tieuDe: "Từ vựng chuyên ngành", ds: [] },
    "trinh-do":     { tieuDe: "Ôn tập theo trình độ", ds: [["tat-ca", "Tất cả"], ["so-cap", "Sơ cấp"], ["trung-cap", "Trung cấp"], ["cao-cap", "Cao cấp"]] }
};

// Tiến độ ban đầu (dữ liệu tĩnh): id bộ => { thuoc: [vị trí thẻ], chuaThuoc: [vị trí thẻ] }
let tienDo = {
    "hsk20-1": { thuoc: [0, 1, 2], chuaThuoc: [4] },
    "hsk30-1": { thuoc: [0], chuaThuoc: [3, 5] },
    "td-luu":  { thuoc: [], chuaThuoc: [1, 3] }
};

let nhomChon = "hsk";
let locChon = "hsk20";
let tuKhoa = "";

// Trạng thái phiên ôn tập
let boDangOn = null;
let hangDoi = [];
let viTri = 0;
let ketQuaPhien = { thuoc: [], chuaThuoc: [] };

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

function layTienDo(id) {
    return tienDo[id] || { thuoc: [], chuaThuoc: [] };
}

function luuTienDo() {
    try { localStorage.setItem("onTapTienDo", JSON.stringify(tienDo)); } catch (e) {}
}

function docTienDo() {
    try {
        const data = JSON.parse(localStorage.getItem("onTapTienDo"));
        if (data) tienDo = data;
    } catch (e) {}
}

// ===== Thống kê tổng =====
function veThongKe() {
    let tong = 0, thuoc = 0, canOn = 0;
    boThe.forEach((b) => {
        const td = layTienDo(b.id);
        tong += b.the.length;
        thuoc += td.thuoc.length;
        canOn += td.chuaThuoc.length;
    });
    const phanTram = tong ? Math.round((thuoc / tong) * 100) : 0;

    $("sKnown").textContent = thuoc;
    $("sReview").textContent = canOn;
    $("sTotal").textContent = tong;
    $("sPercent").textContent = phanTram + "%";
    $("sBar").style.width = phanTram + "%";

    document.querySelectorAll(".group-count").forEach((el) => {
        el.textContent = boThe.filter((b) => b.nhom === el.dataset.count).length;
    });
}

// ===== Bộ lọc con =====
function veBoLoc() {
    const cauHinh = boLoc[nhomChon];
    $("subFilter").innerHTML = cauHinh.ds.map(([key, ten]) =>
        `<button class="sub-btn ${key === locChon ? "active" : ""}" data-loc="${key}">${ten}</button>`
    ).join("");

    $("subFilter").querySelectorAll(".sub-btn").forEach((btn) => {
        btn.onclick = () => {
            locChon = btn.dataset.loc;
            veBoLoc();
            veDanhSach();
        };
    });
}

// ===== Danh sách bộ thẻ =====
function veDanhSach() {
    const kw = boDau(tuKhoa);
    const ds = boThe.filter((b) =>
        b.nhom === nhomChon &&
        (locChon === "tat-ca" || b.loc === locChon) &&
        (!kw || boDau(b.ten + b.nhan).includes(kw))
    );

    const tenLoc = boLoc[nhomChon].ds.find((x) => x[0] === locChon);
    $("listTitle").textContent = boLoc[nhomChon].tieuDe + (tenLoc && locChon !== "tat-ca" ? " · " + tenLoc[1] : "");
    $("listSub").textContent = `${ds.length} bộ thẻ`;

    $("deckGrid").innerHTML = ds.map((b) => {
        const td = layTienDo(b.id);
        const phanTram = Math.round((td.thuoc.length / b.the.length) * 100);
        const hoanThanh = td.thuoc.length === b.the.length;

        return `
        <div class="deck ${b.mau}">
            <div class="deck-cover">
                <span class="deck-hanzi">${b.the[0][0]}</span>
                <span class="deck-icon"><i class="fa-solid ${b.icon}"></i></span>
                <span class="deck-label">${b.nhan}</span>
                ${td.chuaThuoc.length ? `<span class="deck-review"><i class="fa-solid fa-rotate"></i> ${td.chuaThuoc.length} cần ôn</span>` : ""}
            </div>
            <div class="deck-body">
                <h3 class="deck-name">${b.ten}</h3>
                <p class="deck-meta"><i class="fa-regular fa-clone"></i> ${b.the.length} thẻ · Đã thuộc ${td.thuoc.length}/${b.the.length}</p>
                <div class="deck-bar"><div style="width:${phanTram}%"></div></div>
                <button class="deck-btn ${hoanThanh ? "done" : ""}" data-id="${b.id}">
                    ${hoanThanh ? '<i class="fa-solid fa-circle-check"></i> Ôn lại' : '<i class="fa-solid fa-play"></i> Bắt đầu ôn tập'}
                </button>
            </div>
        </div>`;
    }).join("");

    $("emptyBox").style.display = ds.length ? "none" : "flex";

    $("deckGrid").querySelectorAll(".deck-btn").forEach((btn) => {
        btn.onclick = () => batDauOn(btn.dataset.id);
    });
}

// ===== Phiên ôn tập flashcard =====
function batDauOn(id, chiOnChuaThuoc = false) {
    boDangOn = boThe.find((b) => b.id === id);
    const td = layTienDo(id);

    hangDoi = chiOnChuaThuoc
        ? [...ketQuaPhien.chuaThuoc]
        : boDangOn.the.map((_, i) => i);

    viTri = 0;
    ketQuaPhien = { thuoc: [], chuaThuoc: [] };

    $("fcTitle").textContent = boDangOn.ten + " · " + boDangOn.nhan;
    $("studyView").style.display = "block";
    $("resultView").style.display = "none";
    $("modal").classList.add("show");
    veThe();
}

function veThe() {
    const [hanzi, pinyin, nghia] = boDangOn.the[hangDoi[viTri]];
    $("flashcard").classList.remove("flipped");
    $("fcHanzi").textContent = hanzi;
    $("fcHanzi2").textContent = hanzi;
    $("fcPinyin").textContent = pinyin;
    $("fcMeaning").textContent = nghia;
    $("fcCount").textContent = `${viTri + 1}/${hangDoi.length}`;
    $("fcBar").style.width = (viTri / hangDoi.length) * 100 + "%";
}

function lat() {
    $("flashcard").classList.toggle("flipped");
}

function danhGia(daThuoc) {
    const iThe = hangDoi[viTri];
    (daThuoc ? ketQuaPhien.thuoc : ketQuaPhien.chuaThuoc).push(iThe);

    // Cập nhật tiến độ của bộ thẻ
    const td = tienDo[boDangOn.id] || (tienDo[boDangOn.id] = { thuoc: [], chuaThuoc: [] });
    td.thuoc = td.thuoc.filter((x) => x !== iThe);
    td.chuaThuoc = td.chuaThuoc.filter((x) => x !== iThe);
    (daThuoc ? td.thuoc : td.chuaThuoc).push(iThe);
    luuTienDo();

    viTri++;
    if (viTri < hangDoi.length) veThe();
    else ketThuc();
}

function ketThuc() {
    const thuoc = ketQuaPhien.thuoc.length;
    const chua = ketQuaPhien.chuaThuoc.length;

    $("fcBar").style.width = "100%";
    $("studyView").style.display = "none";
    $("resultView").style.display = "block";
    $("rKnown").textContent = thuoc;
    $("rUnknown").textContent = chua;
    $("resultText").textContent = chua
        ? `Bạn đã thuộc ${thuoc}/${thuoc + chua} thẻ. Ôn lại vài từ chưa thuộc nhé!`
        : "Tuyệt vời! Bạn đã thuộc tất cả các thẻ trong lượt này 🎉";
    $("btnRetry").style.display = chua ? "flex" : "none";

    veThongKe();
    veDanhSach();
}

function dongPopup() {
    $("modal").classList.remove("show");
    window.speechSynthesis?.cancel();
}

function docTo(text) {
    if (!("speechSynthesis" in window)) return thongBao("Trình duyệt không hỗ trợ phát âm");
    speechSynthesis.cancel();
    const voice = new SpeechSynthesisUtterance(text);
    voice.lang = "zh-CN";
    voice.rate = 0.8;
    speechSynthesis.speak(voice);
}

// ===== Sự kiện =====
document.addEventListener("DOMContentLoaded", function () {
    docTienDo();
    veThongKe();
    veBoLoc();
    veDanhSach();

    // Đổi nhóm
    document.querySelectorAll(".group-tab").forEach((tab) => {
        tab.onclick = function () {
            document.querySelectorAll(".group-tab").forEach((t) => t.classList.remove("active"));
            this.classList.add("active");
            nhomChon = this.dataset.group;
            const ds = boLoc[nhomChon].ds;
            locChon = ds.length ? ds[0][0] : "tat-ca";
            veBoLoc();
            veDanhSach();
        };
    });

    // Tìm kiếm
    $("searchInput").addEventListener("input", function () {
        tuKhoa = this.value;
        veDanhSach();
    });

    // Flashcard
    $("flashcard").onclick = lat;
    $("btnKnown").onclick = () => danhGia(true);
    $("btnUnknown").onclick = () => danhGia(false);
    $("btnSound").onclick = () => docTo(boDangOn.the[hangDoi[viTri]][0]);
    $("btnRetry").onclick = () => batDauOn(boDangOn.id, true);
    $("btnDone").onclick = dongPopup;
    $("modalClose").onclick = dongPopup;
    $("modal").addEventListener("click", (e) => { if (e.target.id === "modal") dongPopup(); });

    // Phím tắt khi đang ôn
    document.addEventListener("keydown", (e) => {
        if (!$("modal").classList.contains("show")) return;
        if (e.key === "Escape") return dongPopup();
        if ($("studyView").style.display === "none") return;
        if (e.code === "Space") { e.preventDefault(); lat(); }
        if (e.key === "1") danhGia(false);
        if (e.key === "2") danhGia(true);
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