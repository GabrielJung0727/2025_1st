import pandas as pd
import networkx as nx
import matplotlib.pyplot as plt
plt.rc('font', family='AppleGothic')

import os

# 절대 경로로 파일 경로 지정 (예시)
csv_file = '/Users/gabriel/Documents/school/기게학습실습 (화)/03.11/1.csv'

# 파일이 존재하는지 확인
if not os.path.exists(csv_file):
    raise FileNotFoundError(f"파일을 찾을 수 없습니다: {csv_file}")

# CSV 파일 읽기 (인코딩 문제가 발생할 경우 'utf-8' 또는 'cp949' 등을 사용)
df = pd.read_csv(csv_file, encoding='cp949')
print("파일 미리보기:")
print(df.head())

# CSV 파일의 컬럼 확인
print("컬럼 목록:", df.columns.tolist())

# 네트워크 구축을 위한 컬럼 선택
# 예를 들어, '항공사'와 '국가' 컬럼을 사용하는 경우
if '항공사' in df.columns and '국가' in df.columns:
    airline_col = '항공사'
    country_col = '국가'
elif '항공사명' in df.columns and '국가' in df.columns:
    airline_col = '항공사명'
    country_col = '국가'
else:
    airline_col = df.columns[0]
    country_col = df.columns[1]
    print(f"네트워크 구축을 위해 {airline_col}와 {country_col} 컬럼을 사용합니다.")

# 결측치 제거
df.dropna(subset=[airline_col, country_col], inplace=True)

# 이분 그래프(Bipartite Graph) 생성
B = nx.Graph()

# 항공사 노드 (bipartite 속성 0)
airlines = df[airline_col].unique()
B.add_nodes_from(airlines, bipartite=0)

# 국가 노드 (bipartite 속성 1)
countries = df[country_col].unique()
B.add_nodes_from(countries, bipartite=1)

# 각 행의 항공사와 국가 정보를 엣지로 추가 (동일 관계의 경우 가중치 누적)
for idx, row in df.iterrows():
    airline = row[airline_col]
    country = row[country_col]
    if B.has_edge(airline, country):
        B[airline][country]['weight'] += 1
    else:
        B.add_edge(airline, country, weight=1)

print("총 노드 수:", B.number_of_nodes())
print("총 엣지 수:", B.number_of_edges())

# 네트워크 분석: degree centrality 계산
degree_centrality = nx.degree_centrality(B)
top_nodes = sorted(degree_centrality.items(), key=lambda x: x[1], reverse=True)[:10]
print("\n상위 10 노드의 degree centrality:")
for node, centrality in top_nodes:
    print(f"{node}: {centrality:.4f}")

# 네트워크 시각화
plt.figure(figsize=(12, 8))
pos = nx.spring_layout(B, k=0.2)

# 항공사와 국가 노드를 분리하여 색상을 다르게 지정
airline_nodes = [n for n, d in B.nodes(data=True) if d['bipartite'] == 0]
country_nodes = [n for n, d in B.nodes(data=True) if d['bipartite'] == 1]

nx.draw_networkx_nodes(B, pos, nodelist=airline_nodes, node_color='skyblue', node_size=100, label='항공사')
nx.draw_networkx_nodes(B, pos, nodelist=country_nodes, node_color='lightgreen', node_size=150, label='국가')
nx.draw_networkx_edges(B, pos, edge_color='gray')
nx.draw_networkx_labels(B, pos, font_size=8)

plt.title("국토교통부 세계항공사 정보 기반 이분 네트워크")
plt.legend()
plt.axis('off')
plt.show()
