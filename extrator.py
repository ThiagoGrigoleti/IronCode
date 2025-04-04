import re
import numpy as np
from typing import Optional

class ExtratorCaracteristicas:
    def __init__(self):
        self._compilar_padroes()
    
    def _compilar_padroes(self):
        self.palavras_chave = re.compile(r'\b(eval|exec|shell_exec|passthru|system|proc_open|popen|pcntl_exec|assert|create_function|call_user_func(_array)?)\b')
        self.variaveis_requisicao = re.compile(r'\$_(GET|POST|REQUEST|COOKIE|FILES|SERVER|SESSION)\b')
        self.funcoes_seguranca = re.compile(r'\b(htmlspecialchars|htmlentities|filter_input|filter_var|mysqli_real_escape_string|password_hash|password_verify|prepared\s+statement)\b')
        
        self.padroes_vulnerabilidade = {
            'sql_injection': re.compile(r'''(\$_(GET|POST|REQUEST|COOKIE)\s*\[.*?\]\s*['"]?\s*\)?.*?(?:\.|\bOR\b|\bAND\b|\bUNION\b))''', re.IGNORECASE),
            'xss': re.compile(r'''(echo|print|printf)\s*\$_(GET|POST|REQUEST|COOKIE)\s*\[.*?\]''', re.IGNORECASE),
            'file_inclusion': re.compile(r'''(include|require)(_once)?\s*\(\s*\$_(GET|POST|REQUEST)\s*\[.*?\]''', re.IGNORECASE),
            'command_injection': re.compile(r'''(system|exec|shell_exec|passthru|popen|proc_open)\s*\(\s*\$_(GET|POST|REQUEST)\s*\[.*?\]''', re.IGNORECASE),
            'upload_inseguro': re.compile(r'''move_uploaded_file\s*\(\s*\$_(FILES)\s*\[.*?\]\s*,\s*['"]?\.\./''', re.IGNORECASE)
        }

    def _contar_ocorrencias(self, codigo: str, padrao) -> int:
        try:
            return len(padrao.findall(codigo))
        except:
            return 0

    def extrair(self, codigo: str) -> Optional[np.ndarray]:
        try:
            if not codigo or len(codigo) > 10_000_000:
                return None
                
            codigo = self._normalizar_codigo(codigo)
            
            caracteristicas = [
                self._contar_ocorrencias(codigo, self.palavras_chave),
                self._contar_ocorrencias(codigo, self.variaveis_requisicao),
                self._contar_ocorrencias(codigo, self.funcoes_seguranca),
                *[self._contar_ocorrencias(codigo, p) for p in self.padroes_vulnerabilidade.values()],
                self._calcular_media_linhas(codigo),
                self._contar_comentarios(codigo),
                self._contar_aberturas_php(codigo),
                self._contar_variaveis(codigo)
            ]
            
            return np.array(caracteristicas, dtype=np.float32)
        except Exception as e:
            print(f"Erro na extração: {str(e)}")
            return None

    def _normalizar_codigo(self, codigo: str) -> str:
        return re.sub(r'/\/\*.*?\*/|//.*?$', '', codigo, flags=re.MULTILINE|re.DOTALL)

    def _calcular_media_linhas(self, codigo: str) -> float:
        linhas = [ln.strip() for ln in codigo.splitlines() if ln.strip()]
        return round(np.mean([len(ln) for ln in linhas]), 2) if linhas else 0.0

    def _contar_comentarios(self, codigo: str) -> int:
        return len(re.findall(r'//|#|/\*', codigo))

    def _contar_aberturas_php(self, codigo: str) -> int:
        return codigo.count('<?php')

    def _contar_variaveis(self, codigo: str) -> int:
        return len(re.findall(r'\$\w+', codigo))

def extrair_caracteristicas(codigo: str) -> Optional[np.ndarray]:
    return ExtratorCaracteristicas().extrair(codigo)