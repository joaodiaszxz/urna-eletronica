USE urna_didatica;

-- Hash bcrypt de demonstração para a senha "password". Nunca reutilize em produção.
INSERT INTO usuarios (nome, email, senha_hash, perfil)
VALUES ('Administrador Fictício', 'admin@exemplo.invalid',
        '$2y$12$NYNUF5zwXNpexeQyi2eixuDpyvCj6Zx8tuAj0A1BPAQKWMSUTYS4K', 'ADMIN');

INSERT INTO eleicoes (nome, descricao, status, data_inicio)
VALUES ('Eleição Escolar Fictícia 2026',
        'Simulação exclusivamente didática, com pessoas e dados inventados.',
        'EM_ANDAMENTO', NOW());

INSERT INTO partidos (nome, sigla, numero) VALUES
('Partido das Ideias Fictícias', 'PIF', 11),
('Partido da Aprendizagem Simulada', 'PAS', 22);

INSERT INTO candidatos (nome, numero, cargo, foto, partido_id, eleicao_id) VALUES
('Ana Exemplo', 101, 'Representante escolar', '/assets/avatars/ana.svg', 1, 1),
('Bruno Demonstração', 202, 'Representante escolar', '/assets/avatars/bruno.svg', 2, 1);

INSERT INTO eleitores (identificador, nome, senha_hash, status, votou, eleicao_id) VALUES
('ELEITOR001', 'Eleitor Fictício Um', '$2y$12$NYNUF5zwXNpexeQyi2eixuDpyvCj6Zx8tuAj0A1BPAQKWMSUTYS4K', 'ATIVO', FALSE, 1),
('ELEITOR002', 'Eleitor Fictício Dois', '$2y$12$NYNUF5zwXNpexeQyi2eixuDpyvCj6Zx8tuAj0A1BPAQKWMSUTYS4K', 'ATIVO', FALSE, 1),
('ELEITOR003', 'Eleitor Fictício Bloqueado', '$2y$12$NYNUF5zwXNpexeQyi2eixuDpyvCj6Zx8tuAj0A1BPAQKWMSUTYS4K', 'BLOQUEADO', FALSE, 1);
