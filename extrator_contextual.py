import re
import numpy as np
from typing import Dict, List, Optional, Pattern, Any
from functools import lru_cache

class AnalisadorContextual:
    def __init__(self):
        self.padroes = self._carregar_padroes()
        self.funcoes_sanitizacao = [
            'htmlspecialchars', 'htmlentities', 'mysqli_real_escape_string',
            'filter_var', 'filter_input', 'intval', 'floatval', 'strip_tags',
            'escapeshellarg', 'escapeshellcmd', 'password_hash', 'addslashes',
            'urlencode', 'base64_encode', 'json_encode', 'pdo_quote', 
            'ldap_escape', 'pathinfo', 'realpath', 'session_regenerate_id'
        ]
        self._compilar_regex()

    def _compilar_regex(self):
        """Pré-compila todos os padrões regex para melhor performance"""
        self.compiled_patterns = {}
        for categoria, config in self.padroes.items():
            self.compiled_patterns[categoria] = {
                'functions': [re.compile(p, re.DOTALL) for p in config['functions']],
                'variaveis': [re.compile(v) for v in config['variaveis_perigosas']]
            }

    def _carregar_padroes(self) -> Dict[str, Dict]:
    return {
        
        'code_execution': {
            'functions': [
                r'eval\s*\(', r'assert\s*\(', r'preg_replace\s*\(.*/e',
                r'create_function\s*\(', r'call_user_func(_array)?\s*\(',
                r'array_map\s*\(', r'array_filter\s*\(', r'array_reduce\s*\(',
                r'usort\s*\(', r'uasort\s*\(', r'uksort\s*\(',
                r'forward_static_call(_array)?\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE|SERVER)'],
            'sanitizacao_requerida': True
        },

        
        'command_execution': {
            'functions': [
                r'exec\s*\(', r'system\s*\(', r'passthru\s*\(',
                r'shell_exec\s*\(', r'popen\s*\(', r'proc_open\s*\(',
                r'pcntl_exec\s*\(', r'`.*\$'
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)', r'\$argv'],
            'sanitizacao_requerida': True
        },

        
        'file_operations': {
            'functions': [
                r'(include|require)(_once)?\s*\(', r'file_get_contents\s*\(',
                r'fopen\s*\(', r'readfile\s*\(', r'file\s*\(', r'parse_ini_file\s*\(',
                r'simplexml_load_file\s*\(', r'DOMDocument::load(XML)?\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

        
        'file_upload': {
            'functions': [r'move_uploaded_file\s*\(', r'is_uploaded_file\s*\('],
            'variaveis_perigosas': [r'\$_FILES\s*\[.*\]\s*'],
            'sanitizacao_requerida': True
        },

        
        'php_wrappers': {
            'functions': [
                r'php://input', r'php://filter', r'data://',
                r'expect://', r'zip://', r'phar://'
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

     
        'database': {
            'functions': [
                r'mysql_query\s*\(', r'mysqli_query\s*\(', r'pg_query\s*\(',
                r'sqlite_query\s*\(', r'oci_parse\s*\(', r'odbc_exec\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

     
        'serialization': {
            'functions': [r'unserialize\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

        
        'xss': {
            'functions': [
                r'echo\s*\$', r'print\s*\$', r'printf\s*\(.*\$',
                r'sprintf\s*\(.*\$', r'vprintf\s*\(.*\$'
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE|SERVER)'],
            'sanitizacao_requerida': True
        },

       
        'header_manipulation': {
            'functions': [
                r'header\s*\(', r'setcookie\s*\(', r'session_id\s*\(',
                r'header_remove\s*\(', r'setrawcookie\s*\('
            ],
            'variaveis_perigosas': [r'\n', r'\r'],
            'sanitizacao_requerida': True
        },

         
        'ldap_injection': {
            'functions': [r'ldap_search\s*\(', r'ldap_list\s*\(', r'ldap_read\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

        
        'xml_injection': {
            'functions': [
                r'simplexml_load_string\s*\(', r'DOMDocument::load\s*\(',
                r'xml_parse\s*\(', r'xml_parse_into_struct\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

      
        'cryptographic': {
            'functions': [r'md5\s*\(', r'sha1\s*\(', r'crypt\s*\(', r'mcrypt_\w+\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

     
        'variable_handling': {
            'functions': [r'extract\s*\(', r'parse_str\s*\(', r'\$\$'],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

     
        'regex_vulnerabilities': {
            'functions': [
                r'preg_match\s*\(', r'preg_replace\s*\(', r'preg_split\s*\(',
                r'preg_grep\s*\(', r'preg_filter\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

        'memory_corruption': {
            'functions': [r'str_repeat\s*\(', r'pack\s*\(', r'unpack\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

      
        'type_juggling': {
            'functions': [r'in_array\s*\(', r'array_search\s*\(', r'==\s*\$'],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

       
        'ssrf': {
            'functions': [
                r'file_get_contents\s*\(', r'fopen\s*\(', r'curl_exec\s*\(',
                r'fsockopen\s*\(', r'stream_socket_client\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

   
        'path_traversal': {
            'functions': [
                r'file_get_contents\s*\(', r'fopen\s*\(', r'include\s*\(',
                r'realpath\s*\(', r'basename\s*\(', r'dirname\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

 
        'object_injection': {
            'functions': [r'unserialize\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

     
        'reflection': {
            'functions': [
                r'ReflectionFunction::invoke\s*\(', r'ReflectionMethod::invoke\s*\(',
                r'ReflectionClass::newInstance\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },


        'dynamic_functions': {
            'functions': [r'\$(\w+)\s*\(', r'call_user_func\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

        'environment': {
            'functions': [r'putenv\s*\(', r'getenv\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },


        'stream_wrappers': {
            'functions': [
                r'php://input', r'php://filter', r'data://',
                r'expect://', r'zip://', r'phar://'
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

      
        'error_handling': {
            'functions': [
                r'error_reporting\s*\(', r'display_errors\s*\(',
                r'trigger_error\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

  
        'timing_attacks': {
            'functions': [
                r'sleep\s*\(', r'usleep\s*\(', r'time_nanosleep\s*\(',
                r'time_sleep_until\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

 
        'process_control': {
            'functions': [
                r'pcntl_exec\s*\(', r'pcntl_fork\s*\(', r'pcntl_wait\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

        
        'email_injection': {
            'functions': [r'mail\s*\(', r'mb_send_mail\s*\('],
            'variaveis_perigosas': [r'\n', r'\r'],
            'sanitizacao_requerida': True
        },

    
        'xml_deserialization': {
            'functions': [
                r'simplexml_load_string\s*\(', r'DOMDocument::loadXML\s*\('
            ],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

 
        'weak_hashes': {
            'functions': [r'md5\s*\(', r'sha1\s*\(', r'crypt\s*\('],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        },

     
        'variable_variables': {
            'functions': [r'\$\$', r'\{?\$(\w+)\}?'],
            'variaveis_perigosas': [r'\$_(GET|POST|REQUEST|COOKIE)'],
            'sanitizacao_requerida': True
        }
    }

    def _validar_codigo(self, codigo: str) -> bool:
        """Validações básicas do código"""
        return bool(
            codigo and
            len(codigo) <= 1_000_000 and
            '<?php' in codigo
        )

    @lru_cache(maxsize=128)
    def _extrair_escopo(self, codigo: str, posicao: int) -> str:
        """Extrai o escopo do código onde a função foi chamada"""


    @lru_cache(maxsize=256)
    def _verificar_sanitizacao(self, escopo: str) -> List[str]:
        """Verifica funções de sanitização no escopo"""
        sanitizacoes = []
        for func in self.funcoes_sanitizacao:
            if re.search(rf'{func}\s*\(.*\)', escopo):
                sanitizacoes.append(func)
        return sanitizacoes

    def _analisar_contexto(self, codigo: str, match: re.Match, categoria: str) -> Dict[str, Any]:
        """Analisa o contexto de uma função potencialmente perigosa"""
        contexto = {
            'funcao': match.group(0),
            'categoria': categoria,
            'linha': codigo.count('\n', 0, match.start()) + 1,
            'variaveis_perigosas': [],
            'sanitizacoes': []
        }


        for var_regex in self.compiled_patterns[categoria]['variaveis']:
            contexto['variaveis_perigosas'].extend(var_regex.findall(match.group(0)))

      
        escopo = self._extrair_escopo(codigo, match.start())
        contexto['sanitizacoes'] = self._verificar_sanitizacao(escopo)

        return contexto

    def analisar(self, codigo: str) -> List[Dict]:
        """
        Analisa código PHP em busca de vulnerabilidades
        Args:
            codigo (str): Código fonte PHP para análise
        Returns:
            List[Dict]: Lista de vulnerabilidades encontradas com metadados
        """
        if not self._validar_codigo(codigo):
            return []

        vulnerabilidades = []
        
        for categoria, config in self.compiled_patterns.items():
            for pattern in config['functions']:
                for match in pattern.finditer(codigo):
                    contexto = self._analisar_contexto(codigo, match, categoria)
                    
                
                    contexto['vulneravel'] = (
                        len(contexto['variaveis_perigosas']) > 0 and 
                        (not self.padroes[categoria]['sanitizacao_requerida'] or 
                        len(contexto['sanitizacoes']) == 0)
                    )
                    
                    vulnerabilidades.append(contexto)
        
        return self._filtrar_falsos_positivos(vulnerabilidades)

    def _filtrar_falsos_positivos(self, vulnerabilidades: List[Dict]) -> List[Dict]:
        """Filtra resultados com base em regras adicionais"""
        return [v for v in vulnerabilidades if v['vulneravel']]

    def extrair_features(self, codigo: str) -> Optional[np.ndarray]:
        """
        Extrai vetor de características para modelos de ML
        Args:
            codigo (str): Código PHP a ser analisado
        Returns:
            Optional[np.ndarray]: Vetor de características ou None em caso de erro
        """
        try:
            analise = self.analisar(codigo)
            num_categorias = len(self.padroes)
            features = np.zeros(num_categorias * 3 + 6, dtype=np.float32)
          
            for i, categoria in enumerate(self.padroes):
                cat_vulns = [v for v in analise if v['categoria'] == categoria]
                features[i*3] = len(cat_vulns)  # Total
                features[i*3+1] = sum(1 for v in cat_vulns if v['vulneravel'])  # Vulneráveis
                features[i*3+2] = sum(len(v['sanitizacoes']) for v in cat_vulns)  # Sanitizações
            
          
            features[-6] = len(re.findall(r'\$_(GET|POST|REQUEST|COOKIE)', codigo))
            features[-5] = len(re.findall(r'(//|\#|/\*).*?($|\*/)', codigo))
            features[-4] = len(re.findall(r'error_reporting\s*\(', codigo))
            features[-3] = len(re.findall(r'@\w+', codigo))
            features[-2] = len(re.findall(r'<\?php', codigo))
            
            
            total_vulneravel = features[1::3].sum()
            features[-1] = features[2::3].sum() / total_vulneravel if total_vulneravel > 0 else 0
            
            return features
        except Exception as e:
            print(f"Erro na extração: {str(e)}")
            return None

def extrair_caracteristicas(codigo: str) -> Optional[np.ndarray]:
    """
    Função pública para extração de características
    Args:
        codigo (str): Código PHP a ser analisado
    Returns:
        Optional[np.ndarray]: Vetor de características ou None
    """
    return AnalisadorContextual().extrair_features(codigo)