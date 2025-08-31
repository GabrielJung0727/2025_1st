package gabriel.koreanair.ui.navigation

import androidx.compose.runtime.Composable
import androidx.navigation.NavHostController
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import gabriel.koreanair.ui.screens.*

@Composable
fun AppNavigation(navController: NavHostController) {
    NavHost(
        navController = navController,
        startDestination = "login"
    ) {
        composable("login") { LoginScreen(navController = navController) }
        composable("admin_main") { AdminMainScreen() }
        composable("crew_main") { CrewMainScreen() }
        composable("pilot_main") { PilotMainScreen() }
    }
}