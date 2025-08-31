import pandas as pd

# 파일 불러오기
df = pd.read_excel("/Users/gabriel/Documents/school/bigdata-tracker/20250502_학생목록.xlsx")

# 조건: 소프트웨어융합과 + 학번이 23으로 시작
filtered_df = df[
    (df['학과(전공)'] == '소프트웨어융합과') &
    (df['학번'].astype(str).str.startswith('23'))
]

# 결과 저장
filtered_df.to_excel("/Users/gabriel/Documents/school/bigdata-tracker/소융_23학번_정리완료.xlsx", index=False)