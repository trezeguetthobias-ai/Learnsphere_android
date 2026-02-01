package com.example.eventapp

import android.app.AlertDialog
import android.content.Intent
import android.os.Bundle
import android.widget.*
import androidx.appcompat.app.AppCompatActivity
import org.json.JSONArray
import java.net.URL
import java.net.URLEncoder
import kotlin.concurrent.thread

class DashboardActivity : AppCompatActivity() {

    lateinit var courseList: ListView
    lateinit var title: EditText
    lateinit var desc: EditText
    lateinit var addBtn: Button
    lateinit var updateBtn: Button
    lateinit var deleteBtn: Button
    lateinit var logoutBtn: Button

    val courses = ArrayList<Course>()
    val selectedIds = HashSet<Int>()
    val baseUrl = "http://10.0.2.2/Kazi/learnsphere_api/public/index.php"

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_dashboard)

        courseList = findViewById(R.id.courseList)
        title = findViewById(R.id.title)
        desc = findViewById(R.id.desc)
        addBtn = findViewById(R.id.addBtn)
        updateBtn = findViewById(R.id.updateBtn)
        deleteBtn = findViewById(R.id.deleteBtn)
        logoutBtn = findViewById(R.id.logoutBtn)

        courseList.choiceMode = ListView.CHOICE_MODE_MULTIPLE

        loadCourses()

        courseList.setOnItemClickListener { _, _, pos, _ ->
            val id = courses[pos].id
            if (!selectedIds.add(id)) selectedIds.remove(id)
        }

        addBtn.setOnClickListener { addCourse() }
        updateBtn.setOnClickListener { updateCourse() }
        deleteBtn.setOnClickListener { deleteCourses() }
        logoutBtn.setOnClickListener { logout() }
    }

    private fun loadCourses() {
        thread {
            try {
                val res = URL("$baseUrl?route=courses&action=list").readText()
                courses.clear()
                val arr = JSONArray(res)
                for (i in 0 until arr.length()) {
                    val o = arr.getJSONObject(i)
                    courses.add(
                        Course(
                            o.getInt("id"),
                            o.getString("title"),
                            o.getString("description"),
                            o.getString("instructor")
                        )
                    )
                }
                runOnUiThread {
                    courseList.adapter = ArrayAdapter(
                        this,
                        android.R.layout.simple_list_item_multiple_choice,
                        courses.map { "ID:${it.id}\n${it.title}\n${it.instructor}" }
                    )
                    selectedIds.clear()
                }
            } catch (e: Exception) {
                runOnUiThread { toast("Network Error: ${e.message}") }
            }
        }
    }

    private fun addCourse() {
        val t = title.text.toString()
        val d = desc.text.toString()
        if (t.isEmpty() || d.isEmpty()) { toast("Enter title and description"); return }
        thread {
            try {
                val url = "$baseUrl?route=courses&action=add" +
                        "&title=${URLEncoder.encode(t, "UTF-8")}" +
                        "&description=${URLEncoder.encode(d, "UTF-8")}"
                val res = URL(url).readText()
                runOnUiThread {
                    toast(res)
                    title.text.clear(); desc.text.clear()
                    loadCourses()
                }
            } catch (e: Exception) {
                runOnUiThread { toast("Error: ${e.message}") }
            }
        }
    }

    private fun updateCourse() {
        if (selectedIds.size != 1) { toast("Select exactly 1 course to update"); return }
        val id = selectedIds.first()
        val t = title.text.toString(); val d = desc.text.toString()
        if (t.isEmpty() || d.isEmpty()) { toast("Enter title and description"); return }
        thread {
            try {
                val url = "$baseUrl?route=courses&action=update" +
                        "&course_id=$id" +
                        "&title=${URLEncoder.encode(t, "UTF-8")}" +
                        "&description=${URLEncoder.encode(d, "UTF-8")}"
                val res = URL(url).readText()
                runOnUiThread { toast(res); title.text.clear(); desc.text.clear(); loadCourses() }
            } catch (e: Exception) { runOnUiThread { toast("Error: ${e.message}") } }
        }
    }

    private fun deleteCourses() {
        if (selectedIds.isEmpty()) { toast("Select courses to delete"); return }
        AlertDialog.Builder(this)
            .setTitle("Delete Courses")
            .setMessage("Are you sure?")
            .setPositiveButton("Yes") { _, _ ->
                thread {
                    try {
                        selectedIds.forEach { id -> URL("$baseUrl?route=courses&action=delete&course_id=$id").readText() }
                        runOnUiThread { toast("Deleted"); loadCourses() }
                    } catch (e: Exception) { runOnUiThread { toast("Error: ${e.message}") } }
                }
            }
            .setNegativeButton("Cancel", null)
            .show()
    }

    private fun logout() {
        thread { try { URL("$baseUrl?route=auth&action=logout").readText() } catch (_: Exception) {}
            runOnUiThread { startActivity(Intent(this, MainActivity::class.java)); finish() } }
    }

    private fun toast(msg: String) { Toast.makeText(this, msg, Toast.LENGTH_SHORT).show() }
}
