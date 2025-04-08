import tkinter as tk
from tkinter import ttk, filedialog, messagebox
import subprocess
import ast
from PIL import Image, ImageTk  # Adicione no topo do arquivo

class CodeAnalyzerApp:
    def __init__(self, root):
        self.root = root
        self.root.title("Analisador de Código")
        self.root.geometry("800x600")
        
        # Frame principal
        self.main_frame = ttk.Frame(root)
        self.main_frame.pack(fill=tk.BOTH, expand=True, padx=10, pady=10)
        
        # Imagem da logo
        try:
         self.logo_image = ImageTk.PhotoImage(Image.open(r"C:\Users\loubi\OneDrive\Documentos\Projeto de Extensao\IronCode\logo.png").resize((200, 200)))
         self.logo_label = ttk.Label(self.main_frame, image=self.logo_image)
         self.logo_label.pack(side=tk.TOP, pady=10)
        except Exception as e:
            messagebox.showerror("Erro", f"Erro ao carregar imagem: {str(e)}")
        
        # Botões
        self.button_frame = ttk.Frame(self.main_frame)
        self.button_frame.pack(fill=tk.X, pady=5)
        
        self.consult_button = ttk.Button(
            self.button_frame,
            text="Consultar Código",
            command=self.load_code
        )
        self.consult_button.pack(side=tk.LEFT, padx=5)
        
        self.analyze_button = ttk.Button(
            self.button_frame,
            text="Analisar Código",
            command=self.analyze_code
        )
        self.analyze_button.pack(side=tk.LEFT, padx=5)
        
        # Área de texto para código
        self.code_text = tk.Text(
            self.main_frame,
            wrap=tk.WORD,
            font=('Consolas', 10),
            bg='#f0f0f0'
        )
        self.code_text.pack(fill=tk.BOTH, expand=True, pady=5)
        
        # Barra de rolagem
        scrollbar = ttk.Scrollbar(self.code_text)
        scrollbar.pack(side=tk.RIGHT, fill=tk.Y)
        scrollbar.config(command=self.code_text.yview)
        self.code_text.config(yscrollcommand=scrollbar.set)
        
        # Variáveis
        self.current_file = None

    def load_code(self):
        file_path = filedialog.askopenfilename(
            filetypes=[("Arquivos Python", "*.py"), ("Todos os arquivos", "*.*")]
        )
        
        if file_path:
            try:
                with open(file_path, 'r', encoding='utf-8') as file:
                    content = file.read()
                    self.code_text.delete(1.0, tk.END)
                    self.code_text.insert(tk.END, content)
                    self.current_file = file_path
                    messagebox.showinfo("Sucesso", "Código carregado com sucesso!")
            except Exception as e:
                messagebox.showerror("Erro", f"Erro ao ler arquivo:\n{str(e)}")

    def analyze_code(self):
        if not self.current_file:
            messagebox.showwarning("Aviso", "Nenhum arquivo carregado!")
            return
        
        try:
            # Análise de sintaxe
            with open(self.current_file, 'r', encoding='utf-8') as file:
                tree = ast.parse(file.read())
            
            # Análise básica de estilo PEP8 (requer pycodestyle instalado)
            try:
                result = subprocess.run(
                    ['pycodestyle', self.current_file],
                    capture_output=True,
                    text=True
                )
                issues = result.stdout if result.stdout else "Nenhum problema de estilo encontrado!"
            except FileNotFoundError:
                issues = "Instale pycodestyle para verificação de estilo (pip install pycodestyle)"
            
            # Exibir resultados
            analysis_result = (
                f"Análise do arquivo: {self.current_file}\n\n"
                f"Sintaxe válida: ✓\n\n"
                f"Problemas de estilo:\n{issues}"
            )
            
            messagebox.showinfo("Resultado da Análise", analysis_result)
            
        except SyntaxError as e:
            error_msg = f"Erro de sintaxe:\nLinha {e.lineno}: {e.msg}\n{e.text}"
            messagebox.showerror("Erro na Análise", error_msg)
        except Exception as e:
            messagebox.showerror("Erro", f"Erro na análise:\n{str(e)}")

if __name__ == "__main__":
    root = tk.Tk()
    app = CodeAnalyzerApp(root)
    root.mainloop()