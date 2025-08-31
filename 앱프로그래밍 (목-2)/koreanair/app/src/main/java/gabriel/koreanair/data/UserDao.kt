package gabriel.koreanair.data

import android.content.ContentValues
import android.content.Context
import android.database.Cursor

class UserDao(private val context: Context) {
    private val dbHelper = UserDatabaseHelper(context)

    fun insertUser(id: String, username: String, password: String, position: String, widget: String) {
        val db = dbHelper.writableDatabase
        val values = ContentValues().apply {
            put("id", id)
            put("username", username)
            put("password", password)
            put("position", position)
            put("widget", widget)
        }
        db.insert("User", null, values)
        db.close()
    }

    fun getUser(id: String, password: String): User? {
        val db = dbHelper.readableDatabase
        val query = "SELECT * FROM User WHERE id=? AND password=?"
        val cursor: Cursor = db.rawQuery(query, arrayOf(id, password))
        var user: User? = null
        if (cursor.moveToFirst()) {
            val id = cursor.getString(cursor.getColumnIndexOrThrow("id"))
            val uname = cursor.getString(cursor.getColumnIndexOrThrow("username"))
            val pass = cursor.getString(cursor.getColumnIndexOrThrow("password"))
            val pos = cursor.getString(cursor.getColumnIndexOrThrow("position"))
            val wid = cursor.getString(cursor.getColumnIndexOrThrow("widget"))
            user = User(id, uname, pass, pos, wid)
        }
        cursor.close()
        db.close()
        return user
    }

    // 관리자 계정을 자동으로 삽입하는 메서드 (관리자: id: admin, pw: 1234, position: admin)
    fun insertAdminIfNotExists() {
        // 이미 "admin" 계정이 존재하는지 확인합니다.
        val adminUser = getUser("admin", "1234")
        if (adminUser == null) {
            insertUser("admin", "정재원", "1234", "Admin", "1")
        }
    }
}
