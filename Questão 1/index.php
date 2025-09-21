<!--

Parte 1: Conceitos (Valor: 3,0 pontos)
a) Qual é a finalidade da BoletoInterface neste sistema? Por que é importante usá-la?

-- Pensa na interface como um contrato ou como as regras de um time de futebol: todo jogador
tem que saber chutar, passar e marcar. A BoletoInterface diz diz quais “movimentos” todo
boleto precisa saber fazer – por exemplo, gerar código de barras, validar e renderizar.

b) Explique por que a classe BoletoAbstrato precisa ser declarada como abstract. O
que aconteceria se ela não fosse abstrata?

-- É uma receita base: já tem partes prontas (valor, data métodos úteis) e partes em branco que
cada banco completa. Se não fosse abstract, você teria que implementar tudo e perderia a
ideia de ter uma base comum.

c) O método renderizar( ) é implementado na classe abstrata, mas delega a execução
para métodos abstratos. Qual é a vantagem dessa abordagem em termos de reuso e
manutenção?

-- Porque o processo geral é igual pra todos (HTML, PDF, etc.). Cada banco só faz sua parte
específica. Evita repetir código e facilita manutenção.

-->