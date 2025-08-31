package gabriel.koreanair.ui.screens

import android.content.Context
import android.widget.Toast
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
import gabriel.koreanair.data.UserDao

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun LoginScreen(navController: NavController) {
    val backgroundColor = Color(0xFF18204B)
    val textFieldContainer = Color.White
    val outlineColor = Color(0xFFBBBBBB)
    val textColor = Color(0xFF111111)
    val placeholderColor = Color(0xFF666666)
    val buttonColor = Color(0xFF111111)
    val buttonTextColor = Color.White

    val context = LocalContext.current
    // DB 연동을 위한 UserDao 생성
    val userDao = remember { UserDao(context) }

    LaunchedEffect(Unit) {
        userDao.insertAdminIfNotExists()
    }

    // 자동 로그인(로그인 저장) 옵션
    var rememberMe by remember { mutableStateOf(false) }

    Box(
        modifier = Modifier
            .fillMaxSize()
            .background(backgroundColor)
    ) {
        Column(
            modifier = Modifier
                .fillMaxSize()
                .padding(horizontal = 32.dp),
            horizontalAlignment = Alignment.CenterHorizontally,
            verticalArrangement = Arrangement.Center
        ) {
            // 로고
            Image(
                painter = painterResource(id = R.drawable.koreanair_logo),
                contentDescription = "Korean Air Logo",
                modifier = Modifier
                    .width(220.dp)
                    .height(60.dp),
                contentScale = ContentScale.Fit
            )
            Spacer(modifier = Modifier.height(40.dp))

            // 역할 선택 드롭다운
            var expanded by remember { mutableStateOf(false) }
            var selectedRole by remember { mutableStateOf("Select Role") }
            val roles = listOf("Admin", "Crew", "Pilot")
            val arrowRotation: Float by animateFloatAsState(targetValue = if (expanded) 180f else 0f)

            OutlinedTextField(
                value = selectedRole,
                onValueChange = { },
                placeholder = { Text("Position/Role", color = placeholderColor) },
                singleLine = true,
                readOnly = true,
                modifier = Modifier
                    .fillMaxWidth()
                    .height(56.dp)
                    .clickable { expanded = true },
                trailingIcon = {
                    Icon(
                        imageVector = Icons.Default.ArrowDropDown,
                        contentDescription = "Select Role",
                        modifier = Modifier
                            .rotate(arrowRotation)
                            .clickable { expanded = true }
                    )
                },
                colors = TextFieldDefaults.outlinedTextFieldColors(
                    containerColor = textFieldContainer,
                    unfocusedBorderColor = outlineColor,
                    focusedBorderColor = outlineColor,
                    focusedTextColor = textColor,
                    unfocusedTextColor = textColor,
                    focusedPlaceholderColor = placeholderColor,
                    unfocusedPlaceholderColor = placeholderColor
                )
            )
            DropdownMenu(
                expanded = expanded,
                onDismissRequest = { expanded = false },
                modifier = Modifier.fillMaxWidth()
            ) {
                roles.forEach { role ->
                    DropdownMenuItem(
                        text = { Text(role, fontSize = 15.sp, color = textColor) },
                        onClick = {
                            selectedRole = role
                            expanded = false
                        }
                    )
                }
            }
            Spacer(modifier = Modifier.height(16.dp))

            // ID 입력
            var id by remember { mutableStateOf("") }
            OutlinedTextField(
                value = id,
                onValueChange = { id = it },
                placeholder = { Text("ID", color = placeholderColor) },
                singleLine = true,
                modifier = Modifier
                    .fillMaxWidth()
                    .height(56.dp),
                colors = TextFieldDefaults.outlinedTextFieldColors(
                    containerColor = textFieldContainer,
                    unfocusedBorderColor = outlineColor,
                    focusedBorderColor = outlineColor,
                    focusedTextColor = textColor,
                    unfocusedTextColor = textColor,
                    focusedPlaceholderColor = placeholderColor,
                    unfocusedPlaceholderColor = placeholderColor
                )
            )
            Spacer(modifier = Modifier.height(16.dp))

            // Password 입력
            var password by remember { mutableStateOf("") }
            var passwordVisible by remember { mutableStateOf(false) }
            val eyeRotation: Float by animateFloatAsState(targetValue = if (passwordVisible) 360f else 0f)
            OutlinedTextField(
                value = password,
                onValueChange = { password = it },
                placeholder = { Text("Password", color = placeholderColor) },
                singleLine = true,
                visualTransformation = if (passwordVisible) VisualTransformation.None else PasswordVisualTransformation(),
                modifier = Modifier
                    .fillMaxWidth()
                    .height(56.dp),
                trailingIcon = {
                    Icon(
                        imageVector = if (passwordVisible) Icons.Default.Visibility else Icons.Default.VisibilityOff,
                        contentDescription = if (passwordVisible) "Hide password" else "Show password",
                        modifier = Modifier
                            .rotate(eyeRotation)
                            .clickable { passwordVisible = !passwordVisible }
                    )
                },
                colors = TextFieldDefaults.outlinedTextFieldColors(
                    containerColor = textFieldContainer,
                    unfocusedBorderColor = outlineColor,
                    focusedBorderColor = outlineColor,
                    focusedTextColor = textColor,
                    unfocusedTextColor = textColor,
                    focusedPlaceholderColor = placeholderColor,
                    unfocusedPlaceholderColor = placeholderColor
                )
            )
            Spacer(modifier = Modifier.height(8.dp))

            // 자동 로그인 체크박스
            Row(
                verticalAlignment = Alignment.CenterVertically,
                modifier = Modifier.fillMaxWidth()
            ) {
                Checkbox(
                    checked = rememberMe,
                    onCheckedChange = { rememberMe = it },
                    colors = CheckboxDefaults.colors(checkmarkColor = Color.White)
                )
                Text(text = "자동 로그인", fontSize = 14.sp, color = Color.White)
            }
            Spacer(modifier = Modifier.height(24.dp))

            // 로그인 버튼
            Button(
                onClick = {
                    // DB에서 사용자 조회
                    val user = userDao.getUser(id, password)
                    if (user != null && user.position == selectedRole) {
                        if (rememberMe) {
                            val prefs = context.getSharedPreferences("login_prefs", Context.MODE_PRIVATE)
                            prefs.edit().apply {
                                putString("id", id)  // 로그인 시 사용한 id (예: "admin")
                                putString("username", user.username) // 실제 사용자 이름 (예: "정재원")
                                putString("password", password)
                                putString("position", selectedRole)
                                putString("widget", user.widget) // widget 값 (예: "1")
                                apply()
                            }
                        }
                        when (selectedRole) {
                            "Admin" -> navController.navigate("admin_main")
                            "Crew" -> navController.navigate("crew_main")
                            "Pilot" -> navController.navigate("pilot_main")
                        }
                    } else {
                        Toast.makeText(context, "로그인 실패: 올바른 정보를 입력하세요.", Toast.LENGTH_SHORT).show()
                    }
                },
                modifier = Modifier
                    .fillMaxWidth()
                    .height(48.dp),
                colors = ButtonDefaults.buttonColors(containerColor = buttonColor)
            ) {
                Text(text = "Login Services", fontSize = 16.sp, color = buttonTextColor)
            }
        }
    }
}
