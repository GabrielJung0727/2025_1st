package gabriel.koreanair.data

import android.content.Context
import android.database.sqlite.SQLiteDatabase
import android.database.sqlite.SQLiteOpenHelper

private const val DATABASE_NAME = "koreanair.db"
private const val DATABASE_VERSION = 2

class UserDatabaseHelper(context: Context) :
    SQLiteOpenHelper(context, DATABASE_NAME, null, DATABASE_VERSION) {

    override fun onCreate(db: SQLiteDatabase) {
        // User 테이블 생성 예시
        val createUserTable = """
            CREATE TABLE IF NOT EXISTS User(
                id TEXT NOT NULL,
                username TEXT NOT NULL,
                password TEXT NOT NULL,
                position TEXT NOT NULL,
                widget TEXT NOT NULL
            );
        """.trimIndent()
        db.execSQL(createUserTable)
    }

    override fun onUpgrade(db: SQLiteDatabase, oldVersion: Int, newVersion: Int) {
        // 버전이 올라가면 테이블 재생성 등의 작업
        db.execSQL("DROP TABLE IF EXISTS User")
        onCreate(db)
    }
}