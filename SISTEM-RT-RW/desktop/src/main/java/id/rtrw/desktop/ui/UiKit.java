package id.rtrw.desktop.ui;

import javax.swing.BorderFactory;
import javax.swing.JLabel;
import javax.swing.JPanel;
import javax.swing.JScrollPane;
import javax.swing.JComponent;
import javax.swing.border.EmptyBorder;
import javax.swing.JDialog;
import javax.swing.JButton;
import javax.swing.JTextField;
import javax.swing.SwingUtilities;
import javax.swing.JTextArea;
import javax.swing.JOptionPane;
import java.awt.BorderLayout;
import java.awt.Component;
import java.awt.FlowLayout;
import java.awt.Window;
import javax.swing.text.JTextComponent;
import java.awt.Graphics;
import java.awt.Graphics2D;
import java.awt.RenderingHints;
import java.awt.Color;

/** Pembantu kecil untuk membuat komponen dengan gaya tema. */
final class UiKit {

    private UiKit() {
    }

    static JLabel label(String text, float size, boolean bold, Color color) {
        JLabel label = new JLabel(text);
        label.setFont(Theme.font(size, bold));
        label.setForeground(color);
        return label;
    }

    static void styleField(JTextComponent field) {
        field.setFont(Theme.font(14f, false));
        field.setForeground(Theme.text());
        field.setBackground(Theme.surface());
        field.setCaretColor(Theme.text());
        field.setBorder(BorderFactory.createCompoundBorder(
                BorderFactory.createLineBorder(Theme.border(), 1, true),
                new EmptyBorder(10, 14, 10, 14)));
    }

    static void message(Component parent, String title, String message, boolean error) {
        JDialog dialog = dialog(parent, title);
        JPanel content = new JPanel(new BorderLayout(12, 12));
        content.setBorder(new EmptyBorder(18, 20, 18, 20));
        content.setBackground(Theme.surface());
        JLabel label = label("<html><div style='width:320px'>" + escape(message) + "</div></html>",
                13f, false, error ? Theme.danger() : Theme.text());
        content.add(label, BorderLayout.CENTER);
        JButton ok = new FlatButton("OK", error ? FlatButton.Kind.DANGER : FlatButton.Kind.PRIMARY);
        ok.addActionListener(event -> dialog.dispose());
        JPanel actions = new JPanel(new FlowLayout(FlowLayout.RIGHT));
        actions.setOpaque(false);
        actions.add(ok);
        content.add(actions, BorderLayout.SOUTH);
        dialog.setContentPane(content);
        dialog.pack();
        dialog.setLocationRelativeTo(parent instanceof java.awt.Component ? (java.awt.Component) parent : null);
        dialog.setVisible(true);
    }

    static Boolean confirm(Component parent, String title, String message) {
        JDialog dialog = dialog(parent, title);
        final Boolean[] answer = {null};
        JPanel content = new JPanel(new BorderLayout(12, 12));
        content.setBorder(new EmptyBorder(18, 20, 18, 20));
        content.setBackground(Theme.surface());
        content.add(label("<html><div style='width:340px'>" + escape(message) + "</div></html>",
                13f, false, Theme.text()), BorderLayout.CENTER);
        JButton cancel = new FlatButton("Tidak", FlatButton.Kind.NEUTRAL);
        JButton yes = new FlatButton("Ya", FlatButton.Kind.PRIMARY);
        cancel.addActionListener(event -> { answer[0] = false; dialog.dispose(); });
        yes.addActionListener(event -> { answer[0] = true; dialog.dispose(); });
        JPanel actions = new JPanel(new FlowLayout(FlowLayout.RIGHT, 8, 0));
        actions.setOpaque(false);
        actions.add(cancel);
        actions.add(yes);
        content.add(actions, BorderLayout.SOUTH);
        dialog.setContentPane(content);
        dialog.pack();
        dialog.setLocationRelativeTo(parent instanceof java.awt.Component ? (java.awt.Component) parent : null);
        dialog.setVisible(true);
        return answer[0];
    }

    static String prompt(Component parent, String title, String message, String defaultValue) {
        JDialog dialog = dialog(parent, title);
        final String[] answer = {null};
        JPanel content = new JPanel(new BorderLayout(12, 12));
        content.setBorder(new EmptyBorder(18, 20, 18, 20));
        content.setBackground(Theme.surface());
        JLabel label = label(message, 13f, true, Theme.text());
        content.add(label, BorderLayout.NORTH);
        JTextArea field = new JTextArea(defaultValue == null ? "" : defaultValue, 4, 36);
        field.setLineWrap(true);
        field.setWrapStyleWord(true);
        styleField(field);
        JScrollPane scroll = new JScrollPane(field);
        scroll.setPreferredSize(new java.awt.Dimension(440, 130));
        content.add(scroll, BorderLayout.CENTER);
        JButton cancel = new FlatButton("Batal", FlatButton.Kind.NEUTRAL);
        JButton save = new FlatButton("Simpan", FlatButton.Kind.PRIMARY);
        cancel.addActionListener(event -> dialog.dispose());
        save.addActionListener(event -> { answer[0] = field.getText(); dialog.dispose(); });
        JPanel actions = new JPanel(new FlowLayout(FlowLayout.RIGHT, 8, 0));
        actions.setOpaque(false);
        actions.add(cancel);
        actions.add(save);
        content.add(actions, BorderLayout.SOUTH);
        dialog.setContentPane(content);
        dialog.pack();
        dialog.setLocationRelativeTo(parent instanceof java.awt.Component ? (java.awt.Component) parent : null);
        SwingUtilities.invokeLater(field::requestFocusInWindow);
        dialog.setVisible(true);
        return answer[0];
    }

    private static JDialog dialog(Component parent, String title) {
        Window owner = parent == null ? null : SwingUtilities.getWindowAncestor(parent);
        JDialog dialog = new JDialog(owner, title, java.awt.Dialog.ModalityType.APPLICATION_MODAL);
        dialog.setDefaultCloseOperation(JDialog.DISPOSE_ON_CLOSE);
        dialog.setResizable(false);
        return dialog;
    }

    private static String escape(String text) {
        return text == null ? "" : text.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;");
    }

    /** Panel permukaan (kartu) dengan garis tepi tipis. */
    static JPanel card() {
        JPanel panel = new JPanel() {
            private static final long serialVersionUID = 1L;

            @Override
            protected void paintComponent(Graphics graphics) {
                Graphics2D g = (Graphics2D) graphics.create();
                g.setRenderingHint(RenderingHints.KEY_ANTIALIASING, RenderingHints.VALUE_ANTIALIAS_ON);
                g.setColor(Theme.surface());
                g.fillRoundRect(0, 0, getWidth() - 1, getHeight() - 1, 18, 18);
                g.dispose();
            }

            @Override
            protected void paintBorder(Graphics graphics) {
                Graphics2D g = (Graphics2D) graphics.create();
                g.setRenderingHint(RenderingHints.KEY_ANTIALIASING, RenderingHints.VALUE_ANTIALIAS_ON);
                g.setColor(Theme.border());
                g.drawRoundRect(0, 0, getWidth() - 1, getHeight() - 1, 18, 18);
                g.dispose();
            }
        };
        panel.setOpaque(false);
        panel.setBorder(new EmptyBorder(16, 18, 16, 18));
        return panel;
    }
}
