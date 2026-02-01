# LearnSphere API – README

## Base URL

```
http://localhost/learnsphere_api/public/index.php
```

---

## AUTH

### Register Instructor

```
http://localhost/learnsphere_api/public/index.php?route=auth&action=register&username=instructor1&password=1234&role=instructor
```

### Register Learner

```
http://localhost/learnsphere_api/public/index.php?route=auth&action=register&username=learner1&password=1234&role=learner
```

### Login

```
http://localhost/learnsphere_api/public/index.php?route=auth&action=login&username=instructor1&password=1234
```

### Logout

```
http://localhost/learnsphere_api/public/index.php?route=auth&action=logout
```

---

## COURSES (Login required)

### Add Course (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=courses&action=add&title=Java%20Basics&description=Intro%20to%20Java
```

### List All Courses

```
http://localhost/learnsphere_api/public/index.php?route=courses&action=list
```

### My Courses (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=courses&action=my
```

### Update Course (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=courses&action=update&course_id=1&title=Java%20Advanced&description=Updated%20Content
```

### Delete Course (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=courses&action=delete&course_id=1
```

---

## SESSIONS (Login required)

### Add Session (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=sessions&action=add&course_id=1&title=OOP%20Intro&video_url=https://youtube.com/watch?v=xyz
```

### List Sessions by Course

```
http://localhost/learnsphere_api/public/index.php?route=sessions&action=list&course_id=1
```

### Update Session (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=sessions&action=update&session_id=1&title=OOP%20Basics&video_url=https://youtube.com/watch?v=abc
```

### Delete Session (Instructor)

```
http://localhost/learnsphere_api/public/index.php?route=sessions&action=delete&session_id=1
```

### Watch Session (Learner)

```
http://localhost/learnsphere_api/public/index.php?route=sessions&action=watch&session_id=1
```

### View Completion (Learner)

```
http://localhost/learnsphere_api/public/index.php?route=sessions&action=progress
```

