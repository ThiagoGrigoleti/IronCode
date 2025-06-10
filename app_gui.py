# Arquivo: app_gui.py (coloque na raiz do projeto)

import tkinter as tk
from tkinter import ttk, filedialog, messagebox, scrolledtext
import customtkinter as ctk # Usando CustomTkinter para um visual moderno
import threading
import queue
from PIL import Image, ImageTk

# Importa a função que preparamos para a GUI
from php_vulnerability_detector.main import run_prediction_for_gui


class CodeAnalyzerApp:
    def __init__(self, root):
        # --- CORREÇÃO DE SINTAXE ---
        self.root = root
        self.root.title("IronCode - Analisador de Vulnerabilidades PHP")
        self.root.geometry("900x700")
        ctk.set_appearance_mode("light") # ou "dark"
        ctk.set_default_color_theme("blue")

        # --- Variáveis de Estado ---
        self.current_file = None
        self.analysis_queue = queue.Queue() # Fila para comunicação entre threads

        # --- Estrutura da Janela ---
        self.main_frame = ctk.CTkFrame(root)
        self.main_frame.pack(fill=tk.BOTH, expand=True, padx=10, pady=10)

        # Frame superior para botões e caminho do arquivo
        self.top_frame = ctk.CTkFrame(self.main_frame)
        self.top_frame.pack(fill=tk.X, pady=(0, 10))

        self.select_button = ctk.CTkButton(
            self.top_frame, text="Selecionar Arquivo PHP...", command=self.select_file
        )
        self.select_button.pack(side=tk.LEFT, padx=(0, 10))

        self.file_path_label = ctk.CTkLabel(self.top_frame, text="Nenhum arquivo selecionado.", text_color="gray")
        self.file_path_label.pack(side=tk.LEFT, padx=10)

        # Área de texto para o código
        self.code_text = ctk.CTkTextbox(
            self.main_frame, wrap=tk.WORD, font=('Consolas', 12)
        )
        self.code_text.pack(fill=tk.BOTH, expand=True)
        # Tag para destacar vulnerabilidades
        self.code_text.tag_config("vulnerable", background="#FFDDC1", relief="raised", borderwidth=1)


        # Frame inferior para o botão de análise e a barra de status
        self.bottom_frame = ctk.CTkFrame(self.main_frame)
        self.bottom_frame.pack(fill=tk.X, pady=(10, 0))
        
        self.analyze_button = ctk.CTkButton(
            self.bottom_frame, text="ANALISAR CÓDIGO", command=self.start_analysis
        )
        self.analyze_button.pack(side=tk.LEFT)

        self.status_label = ctk.CTkLabel(self.bottom_frame, text="Pronto.")
        self.status_label.pack(side=tk.RIGHT, padx=10)


    def select_file(self):
        file_path = filedialog.askopenfilename(
            title="Selecione um arquivo PHP",
            filetypes=[("Arquivos PHP", "*.php"), ("Todos os arquivos", "*.*")]
        )
        
        if file_path:
            try:
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as file:
                    content = file.read()
                    self.code_text.delete("1.0", tk.END)
                    self.code_text.insert("1.0", content)
                    self.current_file = file_path
                    self.file_path_label.configure(text=os.path.basename(file_path), text_color="black")
                    self.status_label.configure(text="Arquivo carregado. Pronto para análise.")
            except Exception as e:
                messagebox.showerror("Erro de Leitura", f"Não foi possível ler o arquivo:\n{e}")

    def start_analysis(self):
        """Inicia a análise em uma thread separada para não congelar a GUI."""
        if not self.current_file:
            messagebox.showwarning("Aviso", "Por favor, selecione um arquivo para analisar primeiro.")
            return

        # Limpa destaques antigos
        self.code_text.tag_remove("vulnerable", "1.0", tk.END)

        # Desativa o botão e atualiza o status
        self.analyze_button.configure(state="disabled", text="Analisando...")
        self.status_label.configure(text="Carregando modelo e analisando...")

        # Cria e inicia a thread de análise
        analysis_thread = threading.Thread(
            target=self.run_analysis_in_thread,
            args=(self.current_file,)
        )
        analysis_thread.start()

        # Inicia o monitoramento da fila de resultados
        self.process_analysis_queue()

    def run_analysis_in_thread(self, file_path):
        """Esta função roda em segundo plano."""
        result = run_prediction_for_gui(file_path)
        # Coloca o resultado na fila para a thread principal pegar
        self.analysis_queue.put(result)

    def process_analysis_queue(self):
        """Verifica a fila por resultados sem bloquear a GUI."""
        try:
            result = self.analysis_queue.get_nowait()
            # Se encontrou um resultado, processa
            self.display_results(result)
            self.analyze_button.configure(state="normal", text="ANALISAR CÓDIGO")
        except queue.Empty:
            # Se a fila está vazia, verifica de novo em 100ms
            self.root.after(100, self.process_analysis_queue)

    def display_results(self, result):
        """Exibe os resultados em uma nova janela e destaca o código."""
        self.status_label.configure(text="Análise concluída.")

        if not result["success"]:
            messagebox.showerror("Erro na Análise", result["error"])
            return

        # 1. Destacar os tokens vulneráveis no editor principal
        if result["is_vulnerable"] and result["vulnerable_token_indices"]:
            all_tokens = result["all_tokens"]
            for token_index in result["vulnerable_token_indices"]:
                if token_index < len(all_tokens):
                    token = all_tokens[token_index]
                    start_pos = self.find_char_pos(token.start_char)
                    end_pos = self.find_char_pos(token.end_char)
                    if start_pos and end_pos:
                        self.code_text.tag_add("vulnerable", start_pos, end_pos)

        # 2. Criar a janela de pop-up com o relatório
        self.show_result_window(result)
        
    def show_result_window(self, result):
        result_window = ctk.CTkToplevel(self.root)
        result_window.title("Resultado da Análise")
        result_window.geometry("600x400")
        result_window.transient(self.root) # Mantém a janela na frente da principal

        textbox = ctk.CTkTextbox(result_window, wrap="word", font=("Arial", 12))
        textbox.pack(expand=True, fill="both", padx=10, pady=10)

        # Monta o texto do relatório
        report = f"--- RELATÓRIO DE ANÁLISE DE VULNERABILIDADE ---\n\n"
        report += f"Arquivo: {os.path.basename(self.current_file)}\n\n"
        
        status_text = "VULNERÁVEL" if result['is_vulnerable'] else "SEGURO"
        report += f"Status Geral: {status_text}\n"
        report += f"Confiança da Detecção: {result['confidence']:.2%}\n\n"

        if result['is_vulnerable']:
            report += f"Tipo de Vulnerabilidade Previsto: {result['vuln_type']}\n"
            report += f"Confiança da Classificação: {result['type_confidence']:.2%}\n\n"
            report += f"Localização: {len(result['vulnerable_token_indices'])} token(s) potencialmente vulneráveis foram destacados em amarelo no código.\n"
        
        textbox.insert("1.0", report)
        textbox.configure(state="disabled") # Torna o texto somente leitura


    def find_char_pos(self, char_index):
        """Converte um índice de caractere para o formato 'linha.coluna' do Tkinter."""
        # Esta é uma aproximação que pode ser lenta para arquivos muito grandes
        content = self.code_text.get("1.0", "end-1c")
        line = content.count("\n", 0, char_index) + 1
        col = char_index - content.rfind("\n", 0, char_index) - 1
        return f"{line}.{col}"


if __name__ == "__main__":
    # --- CORREÇÃO DE SINTAXE ---
    # Adicionar import de os para a função de exibir o nome do arquivo
    import os
    # Adicionar os imports que a nossa função de GUI precisa
    from php_vulnerability_detector.config import *
    import torch
    
    root = ctk.CTk()
    app = CodeAnalyzerApp(root)
    root.mainloop()