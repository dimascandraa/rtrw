package id.rtrw.desktop.ui;

import id.rtrw.desktop.api.ApiClient;
import id.rtrw.desktop.api.ApiData;

import javax.swing.JFileChooser;
import javax.swing.SwingWorker;
import java.io.File;
import java.nio.file.Files;
import java.util.concurrent.ExecutionException;
import java.util.LinkedHashMap;
import java.util.Map;

final class LetterDecisionPanel extends DataTablePanel {
    private static final long serialVersionUID = 1L;

    LetterDecisionPanel(ApiClient api, SessionListener listener) {
        super(api, "Persetujuan Surat", "Pengajuan surat sesuai peran dan wilayah Anda.",
                (limit, offset, search) -> api.resource("pengajuan-surat", limit, offset, search), listener);
        FlatButton reject = new FlatButton("Tolak", FlatButton.Kind.DANGER);
        FlatButton approve = new FlatButton("Setujui", FlatButton.Kind.PRIMARY);
        reject.addActionListener(e -> decide(false));
        approve.addActionListener(e -> decide(true));
        addAction(reject);
        addAction(approve);
    }

    private void decide(boolean approve) {
        Map<String, Object> row = selectedRow();
        Object value = row == null ? null : ApiData.firstValue(row, "id");
        if (!(value instanceof Number)) {
            UiKit.message(this, "Persetujuan Surat", "Pilih pengajuan surat dengan ID yang valid terlebih dahulu.", true);
            return;
        }

        String note = UiKit.prompt(this, approve ? "Setujui Surat" : "Tolak Surat",
                approve ? "Catatan persetujuan (opsional):" : "Alasan penolakan:", "");
        if (note == null) {
            return;
        }

        Map<String, Object> body = new LinkedHashMap<>();
        body.put("keputusan", approve ? "setuju" : "tolak");
        body.put("catatan", note.trim());
        long id = ((Number) value).longValue();
        new SwingWorker<Object, Void>() {
            @Override
            protected Object doInBackground() throws Exception {
                return api.decideLetter(id, body);
            }
            @Override
            protected void done() {
                try {
                    Object result = get();
                    refresh();
                    if (approve) {
                        JFileChooser chooser = new JFileChooser();
                        chooser.setDialogTitle("Simpan Surat PDF");
                        chooser.setSelectedFile(new File("surat-" + id + ".pdf"));
                        if (chooser.showSaveDialog(LetterDecisionPanel.this) == JFileChooser.APPROVE_OPTION) {
                            File file = chooser.getSelectedFile();
                            if (!file.getName().toLowerCase(java.util.Locale.ROOT).endsWith(".pdf")) {
                                file = new File(file.getAbsolutePath() + ".pdf");
                            }
                            byte[] pdf = api.downloadLetterPdf(id);
                            Files.write(file.toPath(), pdf);
                            UiKit.message(LetterDecisionPanel.this, "Surat Disetujui",
                                    "Nomor surat diterbitkan dan PDF berhasil disimpan.", false);
                        }
                    }
                } catch (ExecutionException ex) {
                    UiKit.message(LetterDecisionPanel.this, "Gagal", errorText(ex.getCause()), true);
                } catch (InterruptedException ex) {
                    Thread.currentThread().interrupt();
                } catch (Exception ex) {
                    UiKit.message(LetterDecisionPanel.this, "Gagal", ex.getMessage(), true);
                }
            }
        }.execute();
    }
}
