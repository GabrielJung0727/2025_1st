package gabriel.koreanair.ui.screens

import android.content.Context
import androidx.compose.animation.core.animateDpAsState
import androidx.compose.animation.core.animateFloatAsState
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.Image
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.ArrowDropDown
import androidx.compose.material.icons.filled.Visibility
import androidx.compose.material.icons.filled.VisibilityOff
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.rotate
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.text.input.VisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.navigation.NavController
import gabriel.koreanair.R

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AdminMainScreen() {
    val context = LocalContext.current
    val prefs = context.getSharedPreferences("login_prefs", Context.MODE_PRIVATE)
    // SharedPreferences에서 로그인 정보를 불러옴 (키는 "username"과 "position"으로 통일)
    val username = prefs.getString("username", "Unknown") ?: "Unknown"
    val position = prefs.getString("position", "Admin") ?: "Admin"
    val widget = prefs.getString("widget", "0") ?: "0"

    Column(
        modifier = Modifier
            .fillMaxSize()
            .background(Color(0xFF18204B)) // 전체 배경: 네이비
    ) {
        // 상단 Row: 로고(왼쪽)와 검색 시스템(오른쪽)
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(8.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            // Koreanair 로고 (XML 벡터 리소스)
            Image(
                painter = painterResource(id = R.drawable.koreanair_l),
                contentDescription = "Koreanair Logo",
                modifier = Modifier.size(width = 240.dp, height = 35.dp),
                contentScale = ContentScale.Fit
            )
            Spacer(modifier = Modifier.weight(1f))
            // Search 시스템 (검색 박스)
            OutlinedTextField(
                value = "",
                onValueChange = {},
                placeholder = { Text("Search", fontSize = 12.sp) },
                modifier = Modifier.width(150.dp),
                singleLine = true,
                colors = TextFieldDefaults.outlinedTextFieldColors(
                    containerColor = Color.White,
                    focusedBorderColor = Color.Gray,
                    unfocusedBorderColor = Color.Gray
                )
            )
        }

        // Animated 환영 메시지 (로고와 검색 아래, 중앙 정렬)
        // 간단한 애니메이션 예시: 오른쪽에서 왼쪽으로 이동
        val animatedOffset by animateDpAsState(targetValue = 1.dp)
        Box(
            modifier = Modifier
                .fillMaxWidth()
                .padding(vertical = 8.dp)
                .offset(x = animatedOffset),
            contentAlignment = Alignment.Center
        ) {
            Text(
                text = "Welcome, $position | $username",
                color = Color.White,
                fontSize = 20.sp
            )
        }

        // 바로가기 영역 (위젯 형식)
        Text(
            text = "바로가기",
            color = Color.Black,
            modifier = Modifier.padding(horizontal = 8.dp)
        )
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(8.dp),
            horizontalArrangement = Arrangement.spacedBy(8.dp)
        ) {
            // 기본적으로 6개의 위젯 표시, 데이터가 없으면 '추가' 아이콘으로 대체 가능
            repeat(6) { index ->
                Box(
                    modifier = Modifier
                        .weight(1f)
                        .aspectRatio(1f)
                        .background(Color.LightGray),
                    contentAlignment = Alignment.Center
                ) {
                    Text(text = "Widget ${index + 1}", fontSize = 12.sp, color = Color.Black)
                }
            }
        }

        // 항공사 알림 영역
        Text(
            text = "알림",
            color = Color.Black,
            modifier = Modifier.padding(horizontal = 8.dp)
        )
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(8.dp),
            horizontalArrangement = Arrangement.spacedBy(8.dp)
        ) {
            // 4개의 알림 미리보기 영역
            repeat(4) { index ->
                Box(
                    modifier = Modifier
                        .weight(1f)
                        .height(80.dp)
                        .background(Color(0xFFF3F4F6)),
                    contentAlignment = Alignment.Center
                ) {
                    Text(text = "알림 ${index + 1}", fontSize = 12.sp, color = Color.Black)
                }
            }
        }
        // 'check all alarm' 버튼
        Button(
            onClick = { /* 알림 메뉴로 이동 */ },
            modifier = Modifier
                .fillMaxWidth()
                .padding(horizontal = 8.dp)
        ) {
            Text(text = "Check all alarm", color = Color.White, fontSize = 14.sp)
        }

        Spacer(modifier = Modifier.weight(1f))
        // 하단 네비게이션 버튼 영역
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .background(Color.DarkGray)
                .padding(8.dp),
            horizontalArrangement = Arrangement.SpaceEvenly,
            verticalAlignment = Alignment.CenterVertically
        ) {
            // 버튼 아이콘은 예시로 텍스트로 표시, 필요 시 실제 아이콘으로 대체
            listOf("Home", "Mypage", "TodoList", "FliteInfo", "UserInfo", "AddData", "More").forEach { label ->
                Button(
                    onClick = { /* 해당 메뉴 페이지로 이동 */ },
                    modifier = Modifier.weight(1f)
                ) {
                    Text(text = label, fontSize = 10.sp, color = Color.White)
                }
            }
        }
    }
}