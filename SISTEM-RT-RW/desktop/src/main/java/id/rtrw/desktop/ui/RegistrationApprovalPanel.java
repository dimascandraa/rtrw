package id.rtrw.desktop.ui;

import id.rtrw.desktop.api.ApiClient;
import id.rtrw.desktop.api.ApiData;

import java.util.Map;

final class RegistrationApprovalPanel extends DataTablePanel {
    private static final long serialVersionUID = 1L;

    RegistrationApprovalPanel(ApiClient api, SessionListener listener) {
        super(api, "Verifikasi Akun", "Pendaftaran yang menunggu persetujuan di wilayah Anda.",
                api::pendingRegistrations, listener);
        FlatButton approve = new FlatButton("Setujui Warga", FlatButton.Kind.PRIMARY);
        approve.addActionListener(e -> approveSelected());
        addAction(approve);
    }

    private void approveSelected() {
        Map<String, Object> row = selectedRow();
        Object value = row == null ? null : ApiData.firstValue(row, "id");
        if (!(value instanceof Number)) {
            UiKit.message(this, "Verifikasi Akun", "Pilih pendaftaran dengan ID yang valid terlebih dahulu.", true);
            return;
        }

        long id = ((Number) value).longValue();
        Boolean answer = UiKit.confirm(this, "Setujui Akun",
                "Setujui pendaftaran ini sebagai akun Warga?");
        if (Boolean.TRUE.equals(answer)) {
            requestAsync(() -> api.approveRegistration(id), this::refresh);
        }
    }
}
