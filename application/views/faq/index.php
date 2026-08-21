<head>
    <title>FAQ Bantuan</title>
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/select2.min.css" rel="stylesheet" />

    <style>
    body {
        background: #f1f5fb;
    }

    .faq-wrapper {
        max-width: 1200px;
        margin: 40px auto;
        border-radius: 20px;
        background: white;
        border: 1px solid #dce3f1;
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        overflow: hidden; /* penting agar border menyatu */
    }

    .faq-container {
        padding: 25px;
    }

    /* NAVBAR DALAM CONTAINER */
    .navbar-custom {
        background: #0d6efd;
        padding: 14px 22px;
        display: flex;
        align-items: center;
        color: white;
        width: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,0.15);
    }

    .navbar-back {
        color: white;
        font-size: 22px;
        cursor: pointer;
        margin-right: 10px;
        padding: 4px 8px;
        border-radius: 8px;
    }
    .navbar-back:hover {
        background: rgba(255,255,255,0.2);
    }

    .navbar-title {
        font-size: 20px;
        font-weight: 700;
    }

    /* SEARCH */
    .search-box {
        background: white;
        padding: 18px 20px; 
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06); 
        margin-top: 5px;
        margin-bottom: 30px;
        border: 1px solid #e8edf7;
    }

    /* === SELECT2 STYLE AGAR SAMA DENGAN INPUT === */
    .select2-container--default .select2-selection--multiple {
        min-height: 50px;
        border: 2px solid #e9ecef;
        border-radius: 12px !important;
        padding: 6px 8px;
        display: flex;
        align-items: center;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #0d6efd;
        color: white;
        border-radius: 8px;
        padding: 4px 8px;
        font-size: 13px;
        margin-top: 4px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
        margin-right: 5px;
    }

    .select2-container {
        width: 100% !important;
        margin-bottom: 12px;
    }

    #faq-search {
        width: 100%;
        height: 50px;
        padding: 12px 15px;
        border-radius: 12px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        font-size: 16px;
    }
    #faq-search:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        outline: none;
    }

    /* FAQ CARD */
    .faq-item {
        background: white;
        padding: 20px 25px;
        margin-bottom: 16px;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        border: 1px solid #e1e6f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .faq-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }
    
    .faq-question {
        font-weight: 700;
        color: #0d6efd; 
        font-size: 18px; 
    }
    
    .faq-answer {
        margin-top: 15px; 
        border-left: 5px solid #0d6efd;
        padding-left: 18px;
        color: #495057; 
        font-size: 16px;
        background-color: #f7f9ff;
        padding-top: 10px;
        padding-bottom: 10px;
        border-radius: 0 5px 5px 0;
    }

    .faq-keyword {
        margin-top: 10px;
    }
    
    .highlight {
        background: #ffecb3;
        padding: 2px 4px;
        border-radius: 5px;
        font-weight: 600;
        color: #343a40;
    }
    .faq-files-wrapper {
        margin-top: 15px;
        padding: 12px 15px;
        background: #f0f5ff;
        border: 1px solid #d7e3ff;
        border-radius: 12px;
    }

    .faq-file-item {
        margin-bottom: 10px;
    }

    .faq-file-item:last-child {
        margin-bottom: 0;
    }

    .faq-file-link {
        font-weight: 600;
        color: #0d6efd;
        text-decoration: none;
    }

    .faq-file-link:hover {
        text-decoration: underline;
    }

    .faq-file-info {
        font-size: 13px;
        color: #555;
        margin-left: 25px;
    }
    </style>
</head>

<body>

<div class="faq-wrapper">

    <!-- NAVBAR DI DALAM CONTAINER -->
    <div class="navbar-custom">
        <div class="navbar-back"></div>
        <div class="navbar-title">FAQ Bantuan <?= $e_menu ?></div>
    </div>

    <div class="faq-container">

        <!-- SEARCH -->
        <div class="search-box">
            <label style="font-weight:600; color:#0d6efd;">Cari Berdasarkan Kata Kunci :</label>
            <select class="form-control select-keyword" id="select-keyword" data-placeholder="Cari Kata Kunci..." multiple="multiple"></select>

            <label style="margin-top:15px; font-weight:600; color:#0d6efd;">Cari Berdasarkan Teks :</label>
            <input type="text" id="faq-search" placeholder="Cari...">
        </div>


        <!-- LIST FAQ -->
        <div id="faq-list"></div>

    </div>
</div>

<script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?= base_url(); ?>assets/js/select2.min.js"></script>

<script>

    var base_url = '<?= base_url(); ?>';

    $(document).ready(function() {

        loadFaq();

        /** SEARCH TANPA DEBOUNCE (REALTIME) */ 
        // $("#faq-search").on("input", function() {
        //     let keyword = $(this).val().trim();
        //     loadFaq(keyword);
        // });
        /** END */


        /** SEARCH WITH DEBOUNCE JEDA 1 DETIK */
        const debouncedSearch = debounce(function(keyword, selectKeywords) {
            loadFaq(keyword, selectKeywords);
        }, 1000);

        $("#faq-search").on("input", function () {
            let keyword = $(this).val().trim();
            let selectKeywords = $("#select-keyword").val()  || [];
            debouncedSearch(keyword, selectKeywords);
        });
        /** END */

        /** KETIKA KEYWORD DIPILIH LAKUKAN LOAD FAQ UNTUK MENCARI FAQ SESUAI KEYWORD */
        $("#select-keyword").on("change", function () {
            let selectKeyword = $(this).val() || [];
            let keywordText = $("#faq-search").val().trim();

            loadFaq(keywordText, selectKeyword);
        });
        /** END */

        /** AMBIL LIST DATA KEYWORD */ 
        $("#select-keyword").select2({
			width: "100%",
			allowClear: true,
			ajax: {
				url: base_url + "main/getKeyword",
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						q: params.term,
					};
					return query;
				},
				processResults: function (data) {
					return {
						results: data,
					};
				},
				cache: false,
			}
		});
        /** END */
    });

    /** HIGHLIGHT KEYWORD FREE TEXT */
    function highlightKeyword(element, keyword) {
        let text = element.html();

        text = text.replace(/<span class="highlight">(.*?)<\/span>/g, "$1");

        if (keyword.length < 1) {
            element.html(text);
            return;
        }

        let pattern = new RegExp("(" + keyword + ")", "gi");
        let newText = text.replace(pattern, '<span class="highlight">$1</span>');

        element.html(newText);
    }
    /** END */

    /** HIGHLIGHT KEYWORD FREETEXT DAN SELECT */
    function highlightMultiple(element, keywords) {
        let text = element.html();

        text = text.replace(/<span class="highlight">(.*?)<\/span>/g, "$1");

        if (!keywords || keywords.length === 0) {
            element.html(text);
            return;
        }

        keywords.forEach(function(kw) {
            if (kw.trim() !== "") {
                let pattern = new RegExp("(" + kw + ")", "gi");
                text = text.replace(pattern, '<span class="highlight">$1</span>');
            }
        });

        element.html(text);
    }
    /** END */

    /** LOAD FAQ SESUAI PENCARIAN MULTIPLE DAN FREE TEXT */
    function loadFaq(keyword = "", selectkeyword = []) {
        $.ajax({
            url: base_url + "main/get_faq_list",
            type: "POST",
            data: { 
                keyword: keyword,
                selectkeyword: selectkeyword,
                i_menu : <?= $i_menu ?> 
            },
            dataType: "json",
            success: function(res) {

                let html = "";

                if (res.length === 0) {
                    $("#faq-list").html("<div class='text-center text-muted'>Tidak ada data ditemukan</div>");
                    return;
                }

                res.forEach(function(item) {

                    html += `
                        <div class="faq-item">
                            <div class="faq-question">${item.e_question}</div>
                            <div class="faq-answer">${item.e_answer}</div>
                            <div class="faq-keyword"><b>Kata Kunci:</b> ${item.keyword}</div>
                    `;

                    /** FILTER UNTUK DATA YANG MEMILIKI DOKUMEN SAJA */
                    let dokumen = [];
                    if (item.dokumen) {
                        if (typeof item.dokumen === "string") {
                            try {
                                dokumen = JSON.parse(item.dokumen);
                            } catch (e) {
                                dokumen = [];
                            }
                        } else if (Array.isArray(item.dokumen)) {
                            dokumen = item.dokumen;
                        } else if (typeof item.dokumen === "object") {
                            dokumen = [item.dokumen];
                        }
                    }

                    /** JIKA ADA YANG MEMILIKI DOKUMEN, RENDER DAN TAMPILKAN  */
                    if (dokumen.length > 0) {
                        html += `<div class="faq-files-wrapper">
                                    <div style="font-weight:600; margin-bottom:8px;">Dokumen Pendukung:</div>`;
                        
                        dokumen.forEach(function(d) {
                            html += `
                                <div class="faq-file-item">
                                    <a href="${d.link}" target="_blank" class="faq-file-link"><i class="ti-file"></i> Preview</a>
                                    <div class="faq-file-info">${d.info}</div>
                                </div>
                            `;
                        });

                        html += `</div>`;
                    }

                    html += `</div>`;
                });

                $("#faq-list").html(html);

                /** HIGHLIGHT KEYWORD */
                $("#faq-list .faq-question, #faq-list .faq-answer, #faq-list .faq-keyword").each(function() {
                    // highlightKeyword($(this), keyword);
                    highlightMultiple($(this), [keyword, ...selectkeyword]);
                });
            }
        });
    }

    /** DEBOUNCE TAHAN AJAX */
    function debounce(fn, delay) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => fn.apply(this, args), delay);
        };
    }

</script>
</body>
