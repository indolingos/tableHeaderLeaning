function status(id, folder) {
    $.ajax({
        type: "post",
        data: {
            id: id,
        },
        url: folder + "/cform/status",
        dataType: "json",
        success: function (data) {
            show(folder + "/cform", "#main");
        },
        error: function () {
            show(folder + "/cform", "#main");
        },
    });
}

function statusAlert(id, text_confirm, folder) {
    swal(
        {
            title: "Apakah Anda yakin?",
            text: text_confirm,
            html: true,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            cancelButtonText: "Batal",
            closeOnConfirm: false,
        },
        function () {
            $.ajax({
                url: folder + "/cform/status",
                type: "POST",
                dataType: "json",
                data: {
                    id: id,
                },
                success: function (res) {
                    if (res.sukses) {
                        swal("Berhasil!", res.message, "success");
                        show(folder + "/cform", "#main");
                    } else {
                        swal("Gagal :(", res.message, "error");
                    }
                },
                error: function () {
                    swal("Error", "Terjadi Kesahalan Tidak Diketahui.", "error");
                },
            });
        },
    );
}

function statusChange(id, folder, i_status) {
    swal(
        {
            title:
                i_status == "1"
                    ? "Approve Customer Ini?"
                    : "Update Status Customer Ini?",
            text: "Anda tidak akan dapat memulihkan data ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: i_status == "1" ? "Ya, Approve!" : "Ya, Update!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: true,
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        i_status: i_status,
                    },
                    url: folder + "/cform/statuschange",
                    dataType: "json",
                    success: function (data) {
                        swal(
                            {
                                title: "Berhasil!",
                                text:
                                    i_status == "1"
                                        ? "Berhasil di Approve!"
                                        : "Berhasil di Update!",
                                /*timer: 3000,*/
                                showConfirmButton: true,
                                type: "success",
                            },
                            function () {
                                show(folder + "/cform", "#main");
                            },
                        );
                    },
                    error: function () {
                        swal(
                            {
                                title: "Maaf!",
                                text:
                                    i_status == "1" ? "Gagal di Approve!" : "Gagal di Update!",
                                showConfirmButton: true,
                                type: "error",
                            },
                            function () {
                                show(folder + "/cform", "#main");
                            },
                        );
                    },
                });
            }
        },
    );
}

function statusChangePelangganBaru(idcustomer, id, folder, istatus) {
    swal(
        {
            title: istatus == "1" ? "Approve Customer Ini?" : "Reject Customer Ini?",
            text: "Anda tidak akan dapat memulihkan data ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: istatus == "1" ? "#00c292" : "#DD6B55",
            confirmButtonText: istatus == "1" ? "Ya, Approve!" : "Ya, Reject!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: true,
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        idcustomer: idcustomer,
                        id: id,
                        istatus: istatus,
                    },
                    url: folder + "/cform/statuschange",
                    dataType: "json",
                    success: function (data) {
                        swal(
                            {
                                title: "Berhasil!",
                                text:
                                    istatus == "1"
                                        ? "Berhasil di Approve!"
                                        : "Berhasil di Reject!",
                                /*timer: 3000,*/
                                showConfirmButton: true,
                                type: "success",
                            },
                            function () {
                                show(folder + "/cform", "#main");
                            },
                        );
                    },
                    error: function () {
                        swal(
                            {
                                title: "Maaf!",
                                text: istatus == "1" ? "Gagal di Approve!" : "Gagal di Reject!",
                                showConfirmButton: true,
                                type: "error",
                            },
                            function () {
                                show(folder + "/cform", "#main");
                            },
                        );
                    },
                });
            }
        },
    );
}

function getMonthMinus1Month() {
    const date = new Date();
    date.setMonth(date.getMonth() - 1);

    const month = String(date.getMonth() + 1).padStart(2, "0"); // bulan 0-based, jadi +1
    const year = date.getFullYear();

    const formatted = `${month}-${year}`;
    return formatted;
}

function sweetclosing(folder, id, d_to = "", jenis = "", name = "") {
    swal(
        {
            title: "Apakah anda yakin?",
            text: `${jenis == "closing" ? "Closing" : "Open Closing"} ${name} period ${$("#dto").val()} - ${getMonthMinus1Month()}`,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: `Ya, ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: true,
        },
        function (isConfirm) {
            if (isConfirm) {
                $(`.confirm`).prop("disabled", true);
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        periode: $("#dto").val(),
                    },
                    url: `${folder}/cform/${jenis == "closing" ? "closing" : "openclosing"}`,
                    dataType: "json",
                    success: function (data) {
                        if (data.sukses === true) {
                            swal(
                                {
                                    title: "Berhasil!",
                                    text: `Berhasil di ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
                                    /*timer: 3000,*/
                                    showConfirmButton: true,
                                    type: "success",
                                },
                                function () {
                                    show(folder + "/cform/index/" + d_to, "#main");
                                },
                            );
                        } else if (data.sukses === false && data.message != null) {
                            swal(
                                {
                                    title: "Maaf!",
                                    text: `Gagal di ${jenis == "closing" ? "Closing" : "Open Closing"}! \n\n Ada dokumen yang masih menggantung \n di period ${$("#dto").val()} - ${getMonthMinus1Month()} : \n\n ${data.message.join("\n")}`,
                                    showConfirmButton: true,
                                    type: "error",
                                },
                                function () {
                                    show(folder + "/cform/index/" + d_to, "#main");
                                },
                            );
                        } else {
                            swal(
                                {
                                    title: "Maaf!",
                                    text: `Gagal di ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
                                    showConfirmButton: true,
                                    type: "error",
                                },
                                function () {
                                    show(folder + "/cform/index/" + d_to, "#main");
                                },
                            );
                        }
                    },
                    error: function () {
                        swal(
                            {
                                title: "Maaf!",
                                text: `Gagal di ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
                                showConfirmButton: true,
                                type: "error",
                            },
                            function () {
                                show(folder + "/cform/index/" + d_to, "#main");
                            },
                        );
                    },
                });
            }
        },
    );
}

function sweetclosingperiode(
    folder,
    id,
    d_ori = "",
    d_from = "",
    d_to = "",
    jenis = "",
    name = "",
) {
    swal(
        {
            title: "Apakah anda yakin?",
            text: `${jenis == "closing" ? "Closing" : "Open Closing"} ${name} period ${$("#periode_awal").val()} - ${$(`#periode_akhir`).val()}`,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: `Ya, ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: true,
        },
        function (isConfirm) {
            if (isConfirm) {
                $(`.confirm`).prop("disabled", true);
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        periode: $("#periode_awal").val(),
                        periode_akhir: $("#periode_akhir").val(),
                    },
                    url: `${folder}/cform/${jenis == "closing" ? "closing" : "openclosing"}`,
                    dataType: "json",
                    success: function (data) {
                        if (data.sukses === true) {
                            swal(
                                {
                                    title: "Berhasil!",
                                    text: `Berhasil di ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
                                    /*timer: 3000,*/
                                    showConfirmButton: true,
                                    type: "success",
                                },
                                function () {
                                    show(folder + "/cform/index/" + d_ori, "#main");
                                },
                            );
                        } else if (data.sukses === false && data.message != null) {
                            swal(
                                {
                                    title: "Maaf!",
                                    text: `Gagal di ${jenis == "closing" ? "Closing" : "Open Closing"}! \n\n Ada dokumen yang masih menggantung \n di period ${$("#periode_awal").val()} - ${$(`#periode_akhir`).val()} : \n\n ${data.message.join("\n")}`,
                                    showConfirmButton: true,
                                    type: "error",
                                },
                                function () {
                                    show(folder + "/cform/index/" + d_ori, "#main");
                                },
                            );
                        } else {
                            swal(
                                {
                                    title: "Maaf!",
                                    text: `Gagal di ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
                                    showConfirmButton: true,
                                    type: "error",
                                },
                                function () {
                                    show(folder + "/cform/index/" + d_ori, "#main");
                                },
                            );
                        }
                    },
                    error: function () {
                        swal(
                            {
                                title: "Maaf!",
                                text: `Gagal di ${jenis == "closing" ? "Closing" : "Open Closing"}!`,
                                showConfirmButton: true,
                                type: "error",
                            },
                            function () {
                                show(folder + "/cform/index/" + d_ori, "#main");
                            },
                        );
                    },
                });
            }
        },
    );
}

function statuschange(
    folder,
    id,
    istatus,
    dfrom,
    dto,
    statusparam,
    ejenisspb = "",
    etelat = "",
    eremarkapprove = "",
) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }

        // need confirmation user
        let needConfirmationUser = false;
        if (istatus == "6" || istatus == "5" || istatus == "9" || istatus == "4") {
            needConfirmationUser = true;
        }

        if (needConfirmationUser) {
            let _type = "";
            switch (istatus) {
                case "6":
                    _type = "Approve";
                    break;

                case "5":
                    _type = "Hapus";
                    break;

                case "9":
                    _type = "Batal";
                    break;

                case "4":
                    _type = "Reject";
                    break;

                default:
                    break;
            }

            swal(
                {
                    title: "Konfirmasi " + _type,
                    text: "Perbarui status dokumen?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya",
                    cancelButtonText: "Tidak",
                    closeOnConfirm: false,
                    closeOnCancel: true,
                },
                function (isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            type: "post",
                            data: {
                                id: id,
                                istatus: istatus,
                                statusparam: statusparam,
                                etelat: etelat,
                                eremarkapprove: eremarkapprove,
                            },
                            url: folder + "/cform/changestatus",
                            dataType: "json",
                            success: function (data) {
                                if (data == "level") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                }else if (data == "master_redaksi_panel") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Master Redaksi dan Panel ada yang belum lengkap, silahkan lengkapi master terlebih dahulu!",
                                            showConfirmButton: true,
                                            type: "info",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data == "approve_pelanggan") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Silahkan approve pelanggan baru terlebih dahulu sebelum approve spb!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data == "check") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Maaf SPB Belum di Check, tolong di Check terlebih dahulu oleh Admin Sales",
                                            showConfirmButton: true,
                                            showCancelButton: true,
                                            confirmButtonText: "Check Sekarang",
                                            cancelButtonText: "Nanti Saja",
                                            type: "warning",
                                            closeOnCancel: true,
                                        },
                                        function (isConfirm) {
                                            if (isConfirm) {
                                                show(
                                                    folder +
                                                    "/cform/check_spb/" +
                                                    id +
                                                    "/" +
                                                    dfrom +
                                                    "/" +
                                                    dto +
                                                    "/" +
                                                    ejenisspb +
                                                    "/" +
                                                    statusparam,
                                                    "#main",
                                                );
                                            } else {
                                                swal(
                                                    {
                                                        title: "Okay!",
                                                        text: "Anda bisa Check nanti, menu check ada di list tampilan dengan icon checkmark :)",
                                                        showConfirmButton: true,
                                                        type: "success",
                                                    },
                                                    function () {
                                                        show(
                                                            folder +
                                                            "/cform/index/" +
                                                            dfrom +
                                                            "/" +
                                                            dto +
                                                            "/" +
                                                            statusparam,
                                                            "#main",
                                                        );
                                                    },
                                                );
                                            }
                                        },
                                    );
                                } else if (data == "level_departement") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Level dan Departement approve tidak sesuai, silahkan ganti level dan departement sesuai urutan approve!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data?.status == "saldo") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: data?.message,
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data?.error && data?.error?.message) {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: data?.error?.message,
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data == true) {
                                    swal(
                                        {
                                            title: "Berhasil!",
                                            text: teks,
                                            /*timer: 3000,*/
                                            showConfirmButton: true,
                                            type: "success",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: teksx,
                                            showConfirmButton: true,
                                            type: "error",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                }
                            },
                            error: function () {
                                swal(
                                    {
                                        title: "Maaf!",
                                        text: teksx,
                                        showConfirmButton: true,
                                        type: "error",
                                    },
                                    function () {
                                        show(
                                            folder +
                                            "/cform/index/" +
                                            dfrom +
                                            "/" +
                                            dto +
                                            "/" +
                                            statusparam,
                                            "#main",
                                        );
                                    },
                                );
                            },
                        });
                    }
                },
            );

            return false;
        }

        // no need confirmation user, status draft, change request, wait approval
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
                statusparam: statusparam,
                etelat: etelat,
                eremarkapprove: eremarkapprove,
            },
            url: folder + "/cform/changestatus",
            dataType: "json",
            success: function (data) {
                if (data == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                } else if (data == "approve_pelanggan") {
                    swal(
                        {
                            title: "Maaf!",
                            text: "Silahkan approve pelanggan baru terlebih dahulu sebelum approve spb!",
                            showConfirmButton: true,
                            type: "warning",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                } else if (data == "check") {
                    swal(
                        {
                            title: "Maaf!",
                            text: "Maaf SPB Belum di Check, tolong di Check terlebih dahulu oleh Admin Sales",
                            showConfirmButton: true,
                            showCancelButton: true,
                            confirmButtonText: "Check Sekarang",
                            cancelButtonText: "Nanti Saja",
                            type: "warning",
                            closeOnCancel: true,
                        },
                        function (isConfirm) {
                            if (isConfirm) {
                                show(
                                    folder +
                                    "/cform/check_spb/" +
                                    id +
                                    "/" +
                                    dfrom +
                                    "/" +
                                    dto +
                                    "/" +
                                    ejenisspb +
                                    "/" +
                                    statusparam,
                                    "#main",
                                );
                            } else {
                                setTimeout(() => {
                                    swal(
                                        {
                                            title: "Okay!",
                                            text: "Anda bisa Check nanti, menu check ada di list tampilan dengan icon checkmark :)",
                                            showConfirmButton: true,
                                            type: "success",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                }, 200);
                            }
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(
                            folder + "/cform/index/" + dfrom + "/" + dto + "/" + statusparam,
                            "#main",
                        );
                    },
                );
            },
        });
    }
}

function statuschangepromise(
    folder,
    id,
    istatus,
    dfrom,
    dto,
    statusparam,
    ejenisspb = "",
    etelat = "",
    eremarkapprove = "",
) {
    return new Promise((resolve, reject) => {
        if (id == "" || id == null) {
            swal("Maaf", "Data gagal diupdate :(", "error");
            return reject("invalid-id");
        } else {
            if (istatus == "2") {
                teks = "Dokumen Terkirim ke Atasan :)";
            } else if (istatus == "3") {
                teks = "Change Request Dokumen :)";
            } else if (istatus == "4") {
                teks = "Dokumen Telah Ditolak :)";
            } else if (istatus == "5") {
                teks = "Dokumen Berhasil Dihapus :)";
            } else if (istatus == "6") {
                teks = "Dokumen Telah Diapprove :)";
            } else if (istatus == "7") {
                teks = "Dokumen Telah Dicancel :)";
            } else if (istatus == "9") {
                teks = "Dokumen Telah Dibatalkan :)";
            } else if (istatus == "11") {
                teks = "Dokumen Telah Terkirim :)";
            } else {
                teks = "Dokumen Berhasil Diupdate :)";
            }

            if (istatus == "2") {
                teksx = "Dokumen Gagal Dikirim ke Atasan :(";
            } else if (istatus == "3") {
                teksx = "Gagal Change Request Dokumen :(";
            } else if (istatus == "4") {
                teksx = "Dokumen Gagal Ditolak :(";
            } else if (istatus == "5") {
                teksx = "Dokumen Gagal Dihapus :(";
            } else if (istatus == "6") {
                teksx = "Dokumen Gagal Diapprove :(";
            } else if (istatus == "7") {
                teksx = "Dokumen Gagal Dicancel :(";
            } else if (istatus == "9") {
                teksx = "Dokumen Gagal Dibatalkan :(";
            } else if (istatus == "11") {
                teksx = "Dokumen Gagal Terkirim :(";
            } else {
                teksx = "Dokumen Gagal Diupdate :(";
            }

            // need confirmation user
            let needConfirmationUser = false;
            if (
                istatus == "6" ||
                istatus == "5" ||
                istatus == "9" ||
                istatus == "4"
            ) {
                needConfirmationUser = true;
            }

            if (needConfirmationUser) {
                let _type = "";
                switch (istatus) {
                    case "6":
                        _type = "Approve";
                        break;

                    case "5":
                        _type = "Hapus";
                        break;

                    case "9":
                        _type = "Batal";
                        break;

                    case "4":
                        _type = "Reject";
                        break;

                    default:
                        break;
                }

                swal(
                    {
                        title: "Konfirmasi " + _type,
                        text: "Perbarui status dokumen?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Ya",
                        cancelButtonText: "Tidak",
                        closeOnConfirm: false,
                        closeOnCancel: true,
                    },
                    function (isConfirm) {
                        if (!isConfirm) {
                            return reject("cancelled-by-user"); // ← user batalkan
                        }

                        $.ajax({
                            type: "post",
                            data: {
                                id: id,
                                istatus: istatus,
                                statusparam: statusparam,
                                etelat: etelat,
                                eremarkapprove: eremarkapprove,
                            },
                            url: folder + "/cform/changestatus",
                            dataType: "json",
                            success: function (data) {
                                if (data == "level") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                    reject(data);
                                } else if (data == "approve_pelanggan") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Silahkan approve pelanggan baru terlebih dahulu sebelum approve spb!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data == "check") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Maaf SPB Belum di Check, tolong di Check terlebih dahulu oleh Admin Sales",
                                            showConfirmButton: true,
                                            showCancelButton: true,
                                            confirmButtonText: "Check Sekarang",
                                            cancelButtonText: "Nanti Saja",
                                            type: "warning",
                                            closeOnCancel: true,
                                        },
                                        function (isConfirm) {
                                            if (isConfirm) {
                                                show(
                                                    folder +
                                                    "/cform/check_spb/" +
                                                    id +
                                                    "/" +
                                                    dfrom +
                                                    "/" +
                                                    dto +
                                                    "/" +
                                                    ejenisspb +
                                                    "/" +
                                                    statusparam,
                                                    "#main",
                                                );
                                            } else {
                                                swal(
                                                    {
                                                        title: "Okay!",
                                                        text: "Anda bisa Check nanti, menu check ada di list tampilan dengan icon checkmark :)",
                                                        showConfirmButton: true,
                                                        type: "success",
                                                    },
                                                    function () {
                                                        show(
                                                            folder +
                                                            "/cform/index/" +
                                                            dfrom +
                                                            "/" +
                                                            dto +
                                                            "/" +
                                                            statusparam,
                                                            "#main",
                                                        );
                                                    },
                                                );
                                            }
                                        },
                                    );
                                    reject(data);
                                } else if (data == "level_departement") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Level dan Departement approve tidak sesuai, silahkan ganti level dan departement sesuai urutan approve!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                    reject(data);
                                } else if (data?.status == "saldo") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: data?.message,
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                    reject(data);
                                } else if (data?.error && data?.error?.message) {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: data?.error?.message,
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                    reject(data);
                                } else if (data == true) {
                                    swal(
                                        {
                                            title: "Berhasil!",
                                            text: teks,
                                            /*timer: 3000,*/
                                            showConfirmButton: true,
                                            type: "success",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                    resolve(data); // ← sukses Promise
                                } else {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: teksx,
                                            showConfirmButton: true,
                                            type: "error",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                    reject(data);
                                }
                            },
                            error: function (err) {
                                swal(
                                    {
                                        title: "Maaf!",
                                        text: teksx,
                                        showConfirmButton: true,
                                        type: "error",
                                    },
                                    function () {
                                        show(
                                            folder +
                                            "/cform/index/" +
                                            dfrom +
                                            "/" +
                                            dto +
                                            "/" +
                                            statusparam,
                                            "#main",
                                        );
                                    },
                                );
                                reject(err);
                            },
                        });
                    },
                );

                return false;
            }

            // no need confirmation user, status draft, change request, wait approval
            $.ajax({
                type: "post",
                data: {
                    id: id,
                    istatus: istatus,
                    statusparam: statusparam,
                    etelat: etelat,
                    eremarkapprove: eremarkapprove,
                },
                url: folder + "/cform/changestatus",
                dataType: "json",
                success: function (data) {
                    if (data == true) {
                        swal(
                            {
                                title: "Berhasil!",
                                text: teks,
                                /*timer: 3000,*/
                                showConfirmButton: true,
                                type: "success",
                            },
                            function () {
                                show(
                                    folder +
                                    "/cform/index/" +
                                    dfrom +
                                    "/" +
                                    dto +
                                    "/" +
                                    statusparam,
                                    "#main",
                                );
                            },
                        );
                        resolve(data);
                    } else if (data == "approve_pelanggan") {
                        swal(
                            {
                                title: "Maaf!",
                                text: "Silahkan approve pelanggan baru terlebih dahulu sebelum approve spb!",
                                showConfirmButton: true,
                                type: "warning",
                            },
                            function () {
                                show(
                                    folder +
                                    "/cform/index/" +
                                    dfrom +
                                    "/" +
                                    dto +
                                    "/" +
                                    statusparam,
                                    "#main",
                                );
                            },
                        );
                    } else if (data == "check") {
                        swal(
                            {
                                title: "Maaf!",
                                text: "Maaf SPB Belum di Check, tolong di Check terlebih dahulu oleh Admin Sales",
                                showConfirmButton: true,
                                showCancelButton: true,
                                confirmButtonText: "Check Sekarang",
                                cancelButtonText: "Nanti Saja",
                                type: "warning",
                                closeOnCancel: true,
                            },
                            function (isConfirm) {
                                if (isConfirm) {
                                    show(
                                        folder +
                                        "/cform/check_spb/" +
                                        id +
                                        "/" +
                                        dfrom +
                                        "/" +
                                        dto +
                                        "/" +
                                        ejenisspb +
                                        "/" +
                                        statusparam,
                                        "#main",
                                    );
                                } else {
                                    setTimeout(() => {
                                        swal(
                                            {
                                                title: "Okay!",
                                                text: "Anda bisa Check nanti, menu check ada di list tampilan dengan icon checkmark :)",
                                                showConfirmButton: true,
                                                type: "success",
                                            },
                                            function () {
                                                show(
                                                    folder +
                                                    "/cform/index/" +
                                                    dfrom +
                                                    "/" +
                                                    dto +
                                                    "/" +
                                                    statusparam,
                                                    "#main",
                                                );
                                            },
                                        );
                                    }, 200);
                                }
                            },
                        );
                        reject(data);
                    } else {
                        swal(
                            {
                                title: "Maaf!",
                                text: teksx,
                                showConfirmButton: true,
                                type: "error",
                            },
                            function () {
                                show(
                                    folder +
                                    "/cform/index/" +
                                    dfrom +
                                    "/" +
                                    dto +
                                    "/" +
                                    statusparam,
                                    "#main",
                                );
                            },
                        );
                        reject(data);
                    }
                },
                error: function (err) {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                    reject(err);
                },
            });
        }
    });
}

// ADA PENGECEKAN STOK PRODUK DAN MATERIAL SAAT APPROVE
function statuschange_khusus(
    folder,
    id,
    istatus,
    dfrom,
    dto,
    statusparam,
    nacc = null,
) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }

        // need confirmation user
        let needConfirmationUser = false;
        if (istatus == "6" || istatus == "5" || istatus == "9" || istatus == "4") {
            needConfirmationUser = true;
        }

        if (needConfirmationUser) {
            let _type = "";
            switch (istatus) {
                case "6":
                    _type = "Approve";
                    break;

                case "5":
                    _type = "Hapus";
                    break;

                case "9":
                    _type = "Batal";
                    break;

                case "4":
                    _type = "Reject";
                    break;

                default:
                    break;
            }

            swal(
                {
                    title: "Konfirmasi " + _type,
                    text: "Perbarui status dokumen?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya",
                    cancelButtonText: "Tidak",
                    closeOnConfirm: false,
                    closeOnCancel: true,
                },
                function (isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            type: "post",
                            data: {
                                id: id,
                                istatus: istatus,
                                nacc: nacc,
                            },
                            url: folder + "/cform/changestatus",
                            dataType: "json",
                            success: function (data) {
                                var msg = String(data.message || "");

                                // Ganti literal \n atau newline dengan <br>
                                msg = msg
                                    .replace(/\\n/g, "<br>")
                                    .replace(/\r\n|\r|\n/g, "<br>");

                                // Bungkus angka/kode tertentu dengan bold + merah
                                // contoh: semua angka -> merah tebal
                                msg = msg.replace(/(\d+)/g, "<b style='color:red'>$1</b>");
                                if (data.status == "level") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: msg,
                                            html: true,
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data.status == "saldo" || data.status == "order") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: msg,
                                            html: true,
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data.status == true) {
                                    swal(
                                        {
                                            title: "Berhasil!",
                                            text: teks,
                                            /*timer: 3000,*/
                                            showConfirmButton: true,
                                            type: "success",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: teksx,
                                            showConfirmButton: true,
                                            type: "error",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                }
                            },
                            error: function () {
                                swal(
                                    {
                                        title: "Maaf!",
                                        text: teksx,
                                        showConfirmButton: true,
                                        type: "error",
                                    },
                                    function () {
                                        show(
                                            folder +
                                            "/cform/index/" +
                                            dfrom +
                                            "/" +
                                            dto +
                                            "/" +
                                            statusparam,
                                            "#main",
                                        );
                                    },
                                );
                            },
                        });
                    }
                },
            );

            return false;
        }

        // no need confirmation user, status draft, change request, wait approval
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
            },
            url: folder + "/cform/changestatus",
            dataType: "json",
            success: function (data) {
                if (data.status == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(
                            folder + "/cform/index/" + dfrom + "/" + dto + "/" + statusparam,
                            "#main",
                        );
                    },
                );
            },
        });
    }
}

function statuschangespmb(folder, id, istatus, dfrom, dto, statusparam, nacc) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }

        // need confirmation user
        let needConfirmationUser = false;
        if (istatus == "6" || istatus == "5" || istatus == "9" || istatus == "4") {
            needConfirmationUser = true;
        }

        if (needConfirmationUser) {
            let _type = "";
            switch (istatus) {
                case "6":
                    _type = "Approve";
                    break;

                case "5":
                    _type = "Hapus";
                    break;

                case "9":
                    _type = "Batal";
                    break;

                case "4":
                    _type = "Reject";
                    break;

                default:
                    break;
            }

            swal(
                {
                    title: "Konfirmasi " + _type,
                    text: "Perbarui status dokumen?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya",
                    cancelButtonText: "Tidak",
                    closeOnConfirm: false,
                    closeOnCancel: true,
                },
                function (isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            type: "post",
                            data: {
                                id: id,
                                istatus: istatus,
                                nacc: nacc,
                            },
                            url: folder + "/cform/changestatus",
                            dataType: "json",
                            success: function (data) {
                                if (data == "level") {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: "Level approve tidak sesuai, silahkan ganti level sesuai urutan approve!",
                                            showConfirmButton: true,
                                            type: "warning",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else if (data == true) {
                                    swal(
                                        {
                                            title: "Berhasil!",
                                            text: teks,
                                            /*timer: 3000,*/
                                            showConfirmButton: true,
                                            type: "success",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                } else {
                                    swal(
                                        {
                                            title: "Maaf!",
                                            text: teksx,
                                            showConfirmButton: true,
                                            type: "error",
                                        },
                                        function () {
                                            show(
                                                folder +
                                                "/cform/index/" +
                                                dfrom +
                                                "/" +
                                                dto +
                                                "/" +
                                                statusparam,
                                                "#main",
                                            );
                                        },
                                    );
                                }
                            },
                            error: function () {
                                swal(
                                    {
                                        title: "Maaf!",
                                        text: teksx,
                                        showConfirmButton: true,
                                        type: "error",
                                    },
                                    function () {
                                        show(
                                            folder +
                                            "/cform/index/" +
                                            dfrom +
                                            "/" +
                                            dto +
                                            "/" +
                                            statusparam,
                                            "#main",
                                        );
                                    },
                                );
                            },
                        });
                    }
                },
            );

            return false;
        }

        // no need confirmation user, status draft, change request, wait approval
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
            },
            url: folder + "/cform/changestatus",
            dataType: "json",
            success: function (data) {
                if (data == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(
                                folder +
                                "/cform/index/" +
                                dfrom +
                                "/" +
                                dto +
                                "/" +
                                statusparam,
                                "#main",
                            );
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(
                            folder + "/cform/index/" + dfrom + "/" + dto + "/" + statusparam,
                            "#main",
                        );
                    },
                );
            },
        });
    }
}

function statuschangetransfer(folder, id, istatus, dfrom, dto) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
            },
            url: folder + "/cform/changestatustransfer",
            dataType: "json",
            success: function (data) {
                if (data == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                    },
                );
            },
        });
    }
}

function statuschangearray(folder, id, istatus, dfrom, dto) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
            },
            url: folder + "/cform/changestatusarray",
            dataType: "json",
            success: function (data) {
                if (data == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                    },
                );
            },
        });
    }
}

function statuschangex(folder, id, istatus, dfrom, dto) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
            },
            url: folder + "/cform/changestatusx",
            dataType: "json",
            success: function (data) {
                if (data == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                    },
                );
            },
        });
    }
}

function changestatus(folder, id, istatus) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan";
        } else {
            teks = "Dokumen Berhasil Diupdate";
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
            },
            url: folder + "/cform/changestatus",
            dataType: "json",
            success: function (data) {
                swal(
                    {
                        title: "Berhasil!",
                        text: teks,
                        /*timer: 3000,   */
                        showConfirmButton: true,
                        type: "success",
                    },
                    function () {
                        show(folder + "/cform", "#main");
                    },
                );
            },
            error: function () {
                show(folder + "/cform", "#main");
            },
        });
    }
}

function updatestatus1(controller, id, istatus) {
    swal(
        {
            title: "Update Draft Ini?",
            text: "Anda tidak akan dapat memulihkan data ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Update!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false,
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        istatus: istatus,
                    },
                    url: controller + "/cform/updatestatus",
                    dataType: "json",
                    success: function (data) {
                        swal("Update!", "Data berhasil Diupdate :)", "success");
                        show(controller + "/cform", "#main");
                    },
                    error: function () {
                        swal("Maaf", "Data gagal diupdate :(", "error");
                    },
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan update :)", "error");
            }
        },
    );
}

function updatestatus2(controller, id, id2, istatus) {
    swal(
        {
            title: "Update Draft Ini?",
            text: "Anda tidak akan dapat memulihkan data ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Update!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false,
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        id2: id2,
                        istatus: istatus,
                    },
                    url: controller + "/cform/updatestatus",
                    dataType: "json",
                    success: function (data) {
                        swal("Update!", "Data berhasil Diupdate :)", "success");
                        show(controller + "/cform", "#main");
                    },
                    error: function () {
                        swal("Maaf", "Data gagal diupdate :(", "error");
                    },
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan update :)", "error");
            }
        },
    );
}

function cancel(controller, id, istatus) {
    swal(
        {
            title: "Apakah anda yakin ?",
            text: "Anda tidak akan dapat memulihkan data ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false,
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "POST",
                    data: {
                        id: id,
                        istatus: istatus,
                    },
                    url: controller + "/cform/updatestatus",
                    dataType: "json",
                    success: function (data) {
                        swal("Dihapus!", "Data berhasil dihapus :)", "success");
                        show(controller + "/cform", "#main");
                    },
                    error: function () {
                        swal("Maaf", "Data gagal dihapus :(", "error");
                    },
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan penghapusan :)", "error");
            }
        },
    );
}

function batalkirim(controller, id, istatus) {
    swal(
        {
            title: "Tarik Draft Dari Atasan?",
            text: "Anda tidak akan dapat memulihkan data ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Tarik!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false,
        },
        function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        istatus: istatus,
                    },
                    url: controller + "/cform/updatestatus",
                    dataType: "json",
                    success: function (data) {
                        swal("Ditarik!", "Draft berhasil Ditarik Kemabali :)", "success");
                        show(controller + "/cform", "#main");
                    },
                    error: function () {
                        swal("Maaf", "Draft gagal ditarik :(", "error");
                    },
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan penarikan :)", "error");
            }
        },
    );
}

function statuschangedebet(folder, id, istatus, dfrom, dto, no, idno) {
    if (id == "" || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == "2") {
            teks = "Dokumen Terkirim ke Atasan :)";
        } else if (istatus == "3") {
            teks = "Change Request Dokumen :)";
        } else if (istatus == "4") {
            teks = "Dokumen Telah Ditolak :)";
        } else if (istatus == "5") {
            teks = "Dokumen Berhasil Dihapus :)";
        } else if (istatus == "6") {
            teks = "Dokumen Telah Diapprove :)";
        } else if (istatus == "7") {
            teks = "Dokumen Telah Dicancel :)";
        } else if (istatus == "9") {
            teks = "Dokumen Telah Dibatalkan :)";
        } else if (istatus == "11") {
            teks = "Dokumen Telah Terkirim :)";
        } else {
            teks = "Dokumen Berhasil Diupdate :)";
        }

        if (istatus == "2") {
            teksx = "Dokumen Gagal Dikirim ke Atasan :(";
        } else if (istatus == "3") {
            teksx = "Gagal Change Request Dokumen :(";
        } else if (istatus == "4") {
            teksx = "Dokumen Gagal Ditolak :(";
        } else if (istatus == "5") {
            teksx = "Dokumen Gagal Dihapus :(";
        } else if (istatus == "6") {
            teksx = "Dokumen Gagal Diapprove :(";
        } else if (istatus == "7") {
            teksx = "Dokumen Gagal Dicancel :(";
        } else if (istatus == "9") {
            teksx = "Dokumen Gagal Dibatalkan :(";
        } else if (istatus == "11") {
            teksx = "Dokumen Gagal Terkirim :(";
        } else {
            teksx = "Dokumen Gagal Diupdate :(";
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                istatus: istatus,
                no: no,
                idno: idno,
            },
            url: folder + "/cform/changestatus",
            dataType: "json",
            success: function (data) {
                if (data == true) {
                    swal(
                        {
                            title: "Berhasil!",
                            text: teks,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                } else {
                    swal(
                        {
                            title: "Maaf!",
                            text: teksx,
                            showConfirmButton: true,
                            type: "error",
                        },
                        function () {
                            show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                        },
                    );
                }
            },
            error: function () {
                swal(
                    {
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    },
                    function () {
                        show(folder + "/cform/index/" + dfrom + "/" + dto, "#main");
                    },
                );
            },
        });
    }
}
