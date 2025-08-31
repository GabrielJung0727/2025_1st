package gabriel.koreanair

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.navigation.compose.rememberNavController
import gabriel.koreanair.ui.navigation.AppNavigation
import gabriel.koreanair.ui.theme.KoreanairTheme

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()
        setContent {
            KoreanairTheme {
                val navController = rememberNavController()
                AppNavigation(navController = navController)
            }
        }
    }
}
