package com.example.eventapp

import android.os.Bundle
import android.widget.*
import androidx.appcompat.app.AppCompatActivity
import java.net.URL
import java.net.URLEncoder
import kotlin.concurrent.thread

class RegisterActivity : AppCompatActivity() {

    val baseUrl = "http://10.0.2.2/Kazi/learnsphere_api/public/index.php"

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_register)

        val username = findViewById<EditText>(R.id.username)
        val password = findViewById<EditText>(R.id.password)
        val role = findViewById<Spinner>(R.id.role)
        val btn = findViewById<Button>(R.id.registerBtn)

        role.adapter = ArrayAdapter(
            this,
            android.R.layout.simple_spinner_dropdown_item,
            arrayOf("learner", "instructor")
        )

        btn.setOnClickListener {
            thread {
                try {
                    val url =
                        "$baseUrl?route=auth&action=register" +
                                "&username=${URLEncoder.encode(username.text.toString(), "UTF-8")}" +
                                "&password=${URLEncoder.encode(password.text.toString(), "UTF-8")}" +
                                "&role=${role.selectedItem}"

                    val res = URL(url).readText()
                    runOnUiThread {
                        Toast.makeText(this, res, Toast.LENGTH_LONG).show()
                        if (res.contains("User registered")) finish()
                    }
                } catch (e: Exception) {
                    runOnUiThread {
                        Toast.makeText(this, "Network Error: ${e.message}", Toast.LENGTH_LONG).show()
                    }
                }
            }
        }
    }
}
