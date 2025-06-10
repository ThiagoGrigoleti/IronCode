# Arquivo: app_gui.py (Versão Estilizada)

import tkinter as tk
from tkinter import filedialog, messagebox
import customtkinter as ctk
import threading
import queue
import os
from PIL import Image

# Importa a função que preparamos para a GUI
# Certifique-se de que o main.py está acessível
from php_vulnerability_detector.main import run_prediction_for_gui

# --- Configuração da Aparência ---
ctk.set_appearance_mode("dark")  # Opções: "light", "dark", "system"
ctk.set_default_color_theme("green")  # Opções: "blue", "green", "dark-blue"


class CodeAnalyzerApp(ctk.CTk):
    def __init__(self):
        super().__init__()

        # --- Configuração da Janela Principal ---
        self.title("IronCode - Analisador de Vulnerabilidades PHP")
        self.geometry("1100x750")
        self.minsize(800, 600)

        # --- Variáveis de Estado ---
        self.current_file = None
        self.analysis_queue = queue.Queue()
        self.all_tokens = [] # Armazena os tokens do arquivo carregado

        # --- Carregar Ícones ---
        # Crie uma pasta 'assets' e coloque os ícones .png lá.
        # Você pode baixar ícones de graça em sites como flaticon.com ou feathericons.com
        try:
            self.folder_icon = ctk.CTkImage(Image.open("assets/folder.png"), size=(20, 20))
            self.analyze_icon = ctk.CTkImage(Image.open("assets/search.png"), size=(20, 20))
        except FileNotFoundError:
            self.folder_icon = None
            self.analyze_icon = None
            print("AVISO: Pasta 'assets' ou ícones não encontrados. Os botões aparecerão sem ícones.")

        # --- Definir Fontes ---
        self.font_regular = ctk.CTkFont(family="Consolas", size=13)
        self.font_bold = ctk.CTkFont(family="Consolas", size=13, weight="bold")

        # --- Configurar o Layout com Grid ---
        # O grid nos dá mais controle sobre o posicionamento dos elementos.
        self.grid_columnconfigure(0, weight=1)
        self.grid_rowconfigure(1, weight=1)

        # --- Frame Superior (Botões e Labels) ---
        self.top_frame = ctk.CTkFrame(self, corner_radius=0)
        self.top_frame.grid(row=0, column=0, sticky="ew", padx=10, pady=10)
        self.top_frame.grid_columnconfigure(1, weight=1)

        self.select_button = ctk.CTkButton(
            self.top_frame, text="Selecionar Arquivo...", image=self.folder_icon,
            command=self.select_file, font=self.font_bold
        )
        self.select_button.grid(row=0, column=0, padx=10, pady=10)

        self.file_path_label = ctk.CTkLabel(self.top_frame, text="Nenhum arquivo selecionado.", text_color="gray", font=self.font_regular)
        self.file_path_label.grid(row=0, column=1, padx=10, pady=10, sticky="w")

        self.analyze_button = ctk.CTkButton(
            self.top_frame, text="ANALISAR CÓDIGO", image=self.analyze_icon,
            command=self.start_analysis, font=self.font_bold, state="disabled"
        )
        self.analyze_button.grid(row=0, column=2, padx=10, pady=10)

        # --- Textbox para o Código ---
        self.code_text = ctk.CTkTextbox(
            self, wrap=tk.WORD, font=self.font_regular, border_width=2
        )
        self.code_text.grid(row=1, column=0, sticky="nsew", padx=10, pady=(0, 10))
        self.code_text.tag_config("vulnerable", background="#E57373", foreground="black", relief="raised", borderwidth=1)

        # --- Frame Inferior (Barra de Progresso e Status) ---
        self.bottom_frame = ctk.CTkFrame(self, corner_radius=0)
        self.bottom_frame.grid(row=2, column=0, sticky="ew", padx=10, pady=(0, 10))
        self.bottom_frame.grid_columnconfigure(0, weight=1)
        
        self.progress_bar = ctk.CTkProgressBar(self.bottom_frame, mode="indeterminate")
        
        self.status_label = ctk.CTkLabel(self.bottom_frame, text="Pronto.", font=self.font_regular)
        self.status_label.grid(row=0, column=0, padx=10, pady=5, sticky="w")

    def select_file(self):
        file_path = filedialog.askopenfilename(
            title="Selecione um arquivo PHP",
            filetypes=[("Arquivos PHP", "*.php"), ("Todos os arquivos", "*.*")]
        )
        if not file_path:
            return

        try:
            with open(file_path, 'r', encoding='utf-8', errors='ignore') as file:
                content = file.read()
                self.code_text.delete("1.0", tk.END)
                self.code_text.insert("1.0", content)
                self.current_file = file_path
                self.file_path_label.configure(text=os.path.basename(file_path), text_color=("black", "white"))
                self.status_label.configure(text="Arquivo carregado. Pronto para análise.")
                self.analyze_button.configure(state="normal")
        except Exception as e:
            messagebox.showerror("Erro de Leitura", f"Não foi possível ler o arquivo:\n{e}")
            self.analyze_button.configure(state="disabled")

    def start_analysis(self):
        self.code_text.tag_remove("vulnerable", "1.0", tk.END)
        self.analyze_button.configure(state="disabled")
        self.status_label.configure(text="Carregando modelo e analisando...")

        # Feedback visual de que algo está acontecendo
        self.progress_bar.grid(row=0, column=1, padx=10, pady=5, sticky="ew")
        self.progress_bar.start()

        analysis_thread = threading.Thread(target=self.run_analysis_in_thread, args=(self.current_file,))
        analysis_thread.start()
        self.process_analysis_queue()

    def run_analysis_in_thread(self, file_path):
        result = run_prediction_for_gui(file_path)
        self.analysis_queue.put(result)

    def process_analysis_queue(self):
        try:
            result = self.analysis_queue.get_nowait()
            self.progress_bar.stop()
            self.progress_bar.grid_forget() # Esconde a barra de progresso
            self.display_results(result)
            self.analyze_button.configure(state="normal")
        except queue.Empty:
            self.after(100, self.process_analysis_queue)

    def display_results(self, result):
        self.status_label.configure(text="Análise concluída.")
        if not result["success"]:
            messagebox.showerror("Erro na Análise", result["error"])
            return

        # Destaque de sintaxe
        if result["is_vulnerable"] and result["vulnerable_token_indices"]:
            self.all_tokens = result["all_tokens"]
            for token_index in result["vulnerable_token_indices"]:
                if token_index < len(self.all_tokens):
                    token = self.all_tokens[token_index]
                    start_pos = self.find_char_pos(token.start_char)
                    end_pos = self.find_char_pos(token.end_char)
                    if start_pos and end_pos:
                        self.code_text.tag_add("vulnerable", start_pos, end_pos)
        
        self.show_result_window(result)

    def show_result_window(self, result):
        result_window = ctk.CTkToplevel(self)
        result_window.title("Resultado da Análise")
        result_window.geometry("600x400")
        result_window.transient(self)
        result_window.attributes("-topmost", True) # Mantém a janela na frente
        result_window.grid_columnconfigure(0, weight=1)
        result_window.grid_rowconfigure(0, weight=1)
        
        textbox = ctk.CTkTextbox(result_window, wrap="word", font=self.font_regular)
        textbox.grid(row=0, column=0, sticky="nsew", padx=10, pady=10)

        report = f"--- RELATÓRIO DE ANÁLISE ---\n\n"
        report += f"Arquivo: {os.path.basename(self.current_file)}\n\n"
        
        status_text = "VULNERÁVEL" if result['is_vulnerable'] else "SEGURO"
        report += f"Status Geral: {status_text}\n"
        report += f"Confiança da Detecção: {result['confidence']:.2%}\n\n"

        if result['is_vulnerable']:
            report += f"Tipo de Vulnerabilidade Previsto: {result['vuln_type']}\n"
            report += f"Confiança da Classificação: {result['type_confidence']:.2%}\n\n"
            report += f"Localização: {len(result['vulnerable_token_indices'])} token(s) potencialmente vulneráveis foram destacados em vermelho claro no código.\n"
        
        textbox.insert("1.0", report)
        textbox.configure(state="disabled")

    def find_char_pos(self, char_index):
        # O método get() do CTkTextbox é o mesmo do tk.Text
        content = self.code_text.get("1.0", "end-1c")
        line = content.count("\n", 0, char_index) + 1
        last_newline = content.rfind("\n", 0, char_index)
        col = char_index - last_newline - 1
        return f"{line}.{col}"

if __name__ == "__main__":
    # Importações necessárias para a função de GUI funcionar
    from php_vulnerability_detector.config import *
    import torch
    
    app = CodeAnalyzerApp()
    app.mainloop()