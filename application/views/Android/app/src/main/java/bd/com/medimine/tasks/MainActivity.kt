package bd.com.medimine.tasks

import android.Manifest
import android.app.Application
import android.app.DatePickerDialog
import android.content.Context
import android.content.pm.PackageManager
import android.os.Bundle
import android.util.Log
import org.json.JSONObject
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.ExperimentalMaterialApi
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.*
import androidx.compose.material.pullrefresh.PullRefreshIndicator
import androidx.compose.material.pullrefresh.pullRefresh
import androidx.compose.material.pullrefresh.rememberPullRefreshState
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.res.painterResource
import androidx.compose.ui.unit.dp
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewmodel.compose.viewModel
import com.google.firebase.messaging.FirebaseMessaging
import kotlinx.coroutines.launch
import retrofit2.HttpException
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Locale

private const val API_BASE_URL = "https://medimine.com.bd/"
private val LogoBlue = Color(13, 78, 125)
private val LogoTeal = Color(26, 169, 138)
private val WorkspaceGray = Color(0xFFF3F3F3)

class MainActivity : ComponentActivity() {
    override fun onCreate(state: Bundle?) {
        super.onCreate(state)
        createTaskNotificationChannel()
        if (android.os.Build.VERSION.SDK_INT >= 33 && checkSelfPermission(Manifest.permission.POST_NOTIFICATIONS) != PackageManager.PERMISSION_GRANTED) {
            requestPermissions(arrayOf(Manifest.permission.POST_NOTIFICATIONS), 40)
        }
        val taskId = intent.getStringExtra("task_id") ?: intent.getStringExtra("action")?.substringAfter("task:")
        setContent { MedimineApp(taskId) }
    }

    private fun createTaskNotificationChannel() {
        if (android.os.Build.VERSION.SDK_INT >= 26) {
            val channel = android.app.NotificationChannel("tasks", "Task notifications", android.app.NotificationManager.IMPORTANCE_HIGH)
            channel.setSound(android.provider.Settings.System.DEFAULT_NOTIFICATION_URI, android.media.AudioAttributes.Builder().setUsage(android.media.AudioAttributes.USAGE_NOTIFICATION).build())
            channel.enableVibration(true)
            channel.lockscreenVisibility = android.app.Notification.VISIBILITY_PUBLIC
            getSystemService(android.app.NotificationManager::class.java).createNotificationChannel(channel)
        }
    }
}

@Composable
fun MedimineApp(notificationTaskId: String? = null, vm: TaskViewModel = viewModel()) {
    MaterialTheme(colorScheme = lightColorScheme(primary = LogoBlue, secondary = LogoTeal, background = WorkspaceGray, surface = Color.White)) {
        LaunchedEffect(notificationTaskId) { notificationTaskId?.toIntOrNull()?.let(vm::openTask) }
        when {
            vm.token == null -> LoginScreen(vm)
            vm.selected != null -> TaskDetailScreen(vm, vm.selected!!)
            vm.creating -> CreateTaskScreen(vm)
            else -> Workspace(vm)
        }
    }
}

@Composable private fun LoginScreen(vm: TaskViewModel) {
    var username by remember { mutableStateOf("") }
    var password by remember { mutableStateOf("") }
    Column(Modifier.fillMaxSize().background(WorkspaceGray).padding(28.dp), verticalArrangement = Arrangement.Center) {
        Text("MEDIMINE", style = MaterialTheme.typography.labelLarge, color = MaterialTheme.colorScheme.primary)
        Text("Tasks that move care forward", style = MaterialTheme.typography.headlineMedium)
        Spacer(Modifier.height(28.dp))
        OutlinedTextField(username, { username = it }, label = { Text("Username or email") }, modifier = Modifier.fillMaxWidth())
        Spacer(Modifier.height(12.dp))
        OutlinedTextField(password, { password = it }, label = { Text("Password") }, modifier = Modifier.fillMaxWidth())
        Spacer(Modifier.height(20.dp))
        Button({ vm.login(username, password) }, enabled = !vm.loading, modifier = Modifier.fillMaxWidth()) { Text(if (vm.loading) "Signing in..." else "Sign in") }
        vm.error?.let { Text(it, color = MaterialTheme.colorScheme.error, modifier = Modifier.padding(top = 12.dp)) }
    }
}

@OptIn(ExperimentalMaterial3Api::class, ExperimentalMaterialApi::class)
@Composable private fun Workspace(vm: TaskViewModel) {
    val drawer = rememberDrawerState(DrawerValue.Closed)
    val scope = rememberCoroutineScope()
    val refreshing = vm.loading
    val pullState = rememberPullRefreshState(refreshing, { vm.refresh() })
    ModalNavigationDrawer(drawerState = drawer, drawerContent = {
        ModalDrawerSheet(modifier = Modifier.width(292.dp), drawerContainerColor = Color.White, drawerContentColor = LogoBlue) {
            Row(Modifier.fillMaxWidth().padding(18.dp), verticalAlignment = Alignment.CenterVertically) {
                Image(painterResource(R.drawable.medimine), "Medimine Connect", contentScale = ContentScale.Fit, modifier = Modifier.size(58.dp))
                Text("MEDIMINE", style = MaterialTheme.typography.titleLarge, color = LogoBlue, modifier = Modifier.padding(start = 12.dp))
            }
            HorizontalDivider(color = WorkspaceGray)
            Text("WORKSPACE", style = MaterialTheme.typography.labelSmall, color = Color.Gray, modifier = Modifier.padding(start = 20.dp, top = 18.dp, bottom = 8.dp))
            DrawerItem("Dashboard", Icons.Default.Dashboard, vm.view == "dashboard") { vm.selectView("dashboard"); scope.launch { drawer.close() } }
            DrawerItem("My tasks", Icons.Default.Assignment, vm.view == "my_tasks") { vm.selectView("my_tasks"); scope.launch { drawer.close() } }
            DrawerItem("Assigned by me", Icons.Default.People, vm.view == "assigned") { vm.selectView("assigned"); scope.launch { drawer.close() } }
            DrawerItem("All tasks", Icons.Default.List, vm.view == "all") { vm.selectView("all"); scope.launch { drawer.close() } }
            DrawerItem("Performance", Icons.Default.Star, false) { vm.error = "Performance view is available in the web portal."; scope.launch { drawer.close() } }
            Spacer(Modifier.weight(1f))
            HorizontalDivider(color = WorkspaceGray, modifier = Modifier.padding(vertical = 12.dp))
            NavigationDrawerItem(
                label = { Text("Log out", color = LogoBlue) },
                icon = { Icon(Icons.Default.ExitToApp, "Log out", tint = LogoBlue) },
                selected = false,
                onClick = { vm.logout(); scope.launch { drawer.close() } },
                modifier = Modifier.padding(horizontal = 12.dp),
                colors = NavigationDrawerItemDefaults.colors(unselectedContainerColor = Color.White)
            )
        }
    }) {
        Scaffold(
            containerColor = WorkspaceGray,
            topBar = { TopAppBar(colors = TopAppBarDefaults.topAppBarColors(containerColor = LogoBlue, titleContentColor = Color.White, navigationIconContentColor = Color.White, actionIconContentColor = Color.White), title = { Text(vm.pageTitle()) }, navigationIcon = { IconButton({ scope.launch { drawer.open() } }) { Icon(Icons.Default.Menu, "Menu") } }, actions = { IconButton({ vm.refresh() }) { Icon(Icons.Default.Refresh, "Refresh") } }) },
            bottomBar = {
                NavigationBar(containerColor = LogoBlue) {
                    NavigationBarItem(selected = vm.view == "dashboard", onClick = { vm.selectView("dashboard") }, icon = { Icon(Icons.Default.Dashboard, "Dashboard") }, label = { Text("Dashboard") }, colors = NavigationBarItemDefaults.colors(selectedIconColor = LogoTeal, selectedTextColor = Color.White, indicatorColor = Color.White.copy(alpha = 0.16f), unselectedIconColor = Color.White, unselectedTextColor = Color.White))
                    NavigationBarItem(selected = vm.view == "my_tasks", onClick = { vm.selectView("my_tasks") }, icon = { Icon(Icons.Default.Assignment, "My tasks") }, label = { Text("My tasks") }, colors = NavigationBarItemDefaults.colors(selectedIconColor = LogoTeal, selectedTextColor = Color.White, indicatorColor = Color.White.copy(alpha = 0.16f), unselectedIconColor = Color.White, unselectedTextColor = Color.White))
                }
            }
        ) { padding ->
            Box(Modifier.fillMaxSize().background(WorkspaceGray).padding(padding).pullRefresh(pullState)) {
                Column(Modifier.fillMaxSize().padding(horizontal = 16.dp)) {
                    vm.dashboard?.let { if (vm.view == "dashboard") Text("Welcome, ${it.user.name}", style = MaterialTheme.typography.headlineSmall) }
                    vm.dashboard?.let { if (vm.view == "dashboard") DashboardStats(it.statistics) }
                    Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                        Text("${if (vm.view == "dashboard") vm.dashboard?.count ?: vm.tasks.size else vm.tasks.size} tasks", style = MaterialTheme.typography.titleMedium)
                        TextButton({ vm.loadStaff(); vm.creating = true }) { Text("Create task") }
                    }
                    OutlinedTextField(vm.search, { vm.search = it; vm.refresh() }, label = { Text("Search task ID, title, description") }, modifier = Modifier.fillMaxWidth())
                    Spacer(Modifier.height(10.dp))
                    LazyColumn(Modifier.fillMaxSize(), verticalArrangement = Arrangement.spacedBy(10.dp), contentPadding = PaddingValues(bottom = 12.dp)) {
                        items(vm.tasks) { task -> TaskCard(task) { vm.openTask(task.id) } }
                    }
                    vm.error?.let { Text(it, color = MaterialTheme.colorScheme.error) }
                }
                PullRefreshIndicator(refreshing, pullState, Modifier.align(Alignment.TopCenter))
            }
        }
    }
}

@Composable private fun DashboardStats(stats: Map<String, Int>) {
    Row(Modifier.fillMaxWidth().padding(vertical = 12.dp), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
        listOf("total" to "Total", "active" to "Active", "completed" to "Done", "overdue" to "Overdue").forEach { (key, label) ->
            Card(Modifier.weight(1f)) {
                Column(Modifier.padding(10.dp)) {
                    Text("${stats[key] ?: 0}", style = MaterialTheme.typography.titleLarge)
                    Text(label, style = MaterialTheme.typography.labelSmall)
                }
            }
        }
    }
}

@Composable private fun DrawerItem(label: String, icon: androidx.compose.ui.graphics.vector.ImageVector, selected: Boolean, action: () -> Unit) {
    NavigationDrawerItem(label = { Text(label, color = LogoBlue, style = MaterialTheme.typography.bodyMedium) }, icon = { Icon(icon, label, tint = if (selected) LogoTeal else LogoBlue, modifier = Modifier.size(21.dp)) }, selected = selected, onClick = action, modifier = Modifier.padding(horizontal = 8.dp, vertical = 1.dp), colors = NavigationDrawerItemDefaults.colors(selectedContainerColor = LogoTeal.copy(alpha = 0.12f), unselectedContainerColor = Color.White, selectedTextColor = LogoBlue, unselectedTextColor = LogoBlue))
}

@Composable private fun TaskCard(task: Task, open: () -> Unit) {
    Card(onClick = open, colors = CardDefaults.cardColors(containerColor = Color.White), elevation = CardDefaults.cardElevation(defaultElevation = 3.dp), modifier = Modifier.fillMaxWidth()) {
        Column(Modifier.padding(16.dp)) {
            Text(task.task_id, style = MaterialTheme.typography.labelSmall, color = LogoBlue)
            Text(task.task_title, style = MaterialTheme.typography.titleMedium)
            Text("${(task.status ?: "not_started").replace('_', ' ')} • ${task.priority ?: "medium"} • ${task.progress ?: 0}%", style = MaterialTheme.typography.bodySmall)
            Text("To: ${task.assigned_to_name ?: "Unassigned"} | Due: ${task.deadline ?: "No deadline"}", style = MaterialTheme.typography.bodySmall)
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable private fun TaskDetailScreen(vm: TaskViewModel, task: Task) {
    var message by remember { mutableStateOf("") }
    Scaffold(topBar = { TopAppBar(title = { Text(task.task_id) }, navigationIcon = { IconButton({ vm.selected = null }) { Icon(Icons.Default.ArrowBack, "Back") } }) }) { padding ->
        Column(Modifier.padding(padding).padding(16.dp)) {
            Text(task.task_title, style = MaterialTheme.typography.headlineSmall)
            Text(task.task_description ?: "No description", modifier = Modifier.padding(vertical = 12.dp))
            Text("${(task.status ?: "not_started").replace('_', ' ')} • ${task.progress ?: 0}% • ${task.priority ?: "medium"}")
            Spacer(Modifier.height(16.dp))
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                Button({ vm.updateStatus(task.id, "in_progress", 50) }) { Text("Start") }
                Button({ vm.updateStatus(task.id, "completed", 100) }) { Text("Complete") }
            }
            Spacer(Modifier.height(16.dp))
            OutlinedTextField(message, { message = it }, label = { Text("Add a message") }, modifier = Modifier.fillMaxWidth())
            Button({ vm.sendMessage(task.id, message); message = "" }, enabled = message.isNotBlank()) { Text("Send message") }
            task.messages.orEmpty().forEach { Text("${it.name ?: "User"}: ${it.message}", modifier = Modifier.padding(top = 8.dp)) }
            Text("History", style = MaterialTheme.typography.titleMedium, modifier = Modifier.padding(top = 18.dp))
            task.history.orEmpty().forEach { Text("${it.action_type}: ${it.action_description}", style = MaterialTheme.typography.bodySmall, modifier = Modifier.padding(top = 5.dp)) }
            vm.error?.let { Text(it, color = MaterialTheme.colorScheme.error) }
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable private fun CreateTaskScreen(vm: TaskViewModel) {
    var title by remember { mutableStateOf("") }
    var description by remember { mutableStateOf("") }
    var deadline by remember { mutableStateOf("") }
    var staffSearch by remember { mutableStateOf("") }
    var roleMenuOpen by remember { mutableStateOf(false) }
    var staffMenuOpen by remember { mutableStateOf(false) }
    var selectedRole by remember { mutableStateOf<PermittedRole?>(null) }
    var selectedStaff by remember { mutableStateOf<StaffMember?>(null) }

    val context = androidx.compose.ui.platform.LocalContext.current
    val dateFormat = remember { SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.US) }
    val calendar = remember { Calendar.getInstance() }

    val filteredStaff = vm.staff.filter { staff ->
        (selectedRole == null || staff.role_id == selectedRole?.id) &&
        ("${staff.name ?: ""} ${staff.surname ?: ""}").contains(staffSearch, ignoreCase = true)
    }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Create task") },
                navigationIcon = { IconButton({ vm.creating = false }) { Icon(Icons.Default.ArrowBack, "Back") } }
            )
        }
    ) { padding ->
        Column(Modifier.padding(padding).padding(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {

            Box(Modifier.fillMaxWidth()) {
                OutlinedButton({ roleMenuOpen = true }, modifier = Modifier.fillMaxWidth()) {
                    Text(selectedRole?.name ?: "Select permitted assignee role")
                }
                DropdownMenu(expanded = roleMenuOpen, onDismissRequest = { roleMenuOpen = false }) {
                    if (vm.roles.isEmpty()) {
                        DropdownMenuItem(text = { Text("No permitted roles found") }, onClick = { roleMenuOpen = false })
                    } else {
                        vm.roles.forEach { role ->
                            DropdownMenuItem(
                                text = { Text(role.name ?: "Role ${role.id}") },
                                onClick = {
                                    selectedRole = role
                                    selectedStaff = null
                                    staffSearch = ""
                                    roleMenuOpen = false
                                }
                            )
                        }
                    }
                }
            }

            OutlinedTextField(title, { title = it }, label = { Text("Title") }, modifier = Modifier.fillMaxWidth())
            OutlinedTextField(description, { description = it }, label = { Text("Description") }, modifier = Modifier.fillMaxWidth())

            Box(Modifier.fillMaxWidth()) {
                OutlinedButton(
                    { if (selectedRole != null) staffMenuOpen = true },
                    enabled = selectedRole != null,
                    modifier = Modifier.fillMaxWidth()
                ) {
                    Text(selectedStaff?.let { "Assign to: ${it.name ?: ""} ${it.surname ?: ""}" } ?: if (selectedRole == null) "Select role first" else "Select staff")
                }
                DropdownMenu(expanded = staffMenuOpen, onDismissRequest = { staffMenuOpen = false }) {
                    OutlinedTextField(
                        staffSearch,
                        { staffSearch = it },
                        label = { Text("Search staff in selected role") },
                        modifier = Modifier.padding(8.dp)
                    )
                    if (filteredStaff.isEmpty()) {
                        DropdownMenuItem(text = { Text("No staff available for this role") }, onClick = { staffMenuOpen = false })
                    } else {
                        filteredStaff.forEach { staff ->
                            DropdownMenuItem(
                                text = {
                                    Text("${staff.name ?: ""} ${staff.surname ?: ""}".trim() + " - " + (staff.role_name ?: "Selected role"))
                                },
                                onClick = {
                                    selectedStaff = staff
                                    staffMenuOpen = false
                                    staffSearch = ""
                                }
                            )
                        }
                    }
                }
            }

            OutlinedButton(
                {
                    DatePickerDialog(
                        context,
                        { _, year, month, day ->
                            calendar.set(year, month, day, 17, 0, 0)
                            deadline = dateFormat.format(calendar.time)
                        },
                        calendar.get(Calendar.YEAR),
                        calendar.get(Calendar.MONTH),
                        calendar.get(Calendar.DAY_OF_MONTH)
                    ).show()
                },
                modifier = Modifier.fillMaxWidth()
            ) {
                Text(if (deadline.isBlank()) "Select deadline" else deadline)
            }

            Button(
                {
                    selectedStaff?.let { vm.createTask(title, description, it.id, selectedRole?.id, deadline) }
                },
                enabled = title.isNotBlank() && description.isNotBlank() && selectedRole != null && selectedStaff != null && deadline.isNotBlank(),
                modifier = Modifier.fillMaxWidth()
            ) {
                Text("Create task")
            }

            vm.error?.let { Text(it, color = MaterialTheme.colorScheme.error) }
        }
    }
}

class TaskViewModel(application: Application) : AndroidViewModel(application) {
    var token by mutableStateOf<String?>(null)
    var dashboard by mutableStateOf<Dashboard?>(null)
    var tasks by mutableStateOf<List<Task>>(emptyList())
    var staff by mutableStateOf<List<StaffMember>>(emptyList())
    var roles by mutableStateOf<List<PermittedRole>>(emptyList())
    var selected by mutableStateOf<Task?>(null)
    var creating by mutableStateOf(false)
    var loading by mutableStateOf(false)
    var error by mutableStateOf<String?>(null)
    var search by mutableStateOf("")
    var view by mutableStateOf("dashboard")

    private val scope = kotlinx.coroutines.CoroutineScope(kotlinx.coroutines.Dispatchers.Main)

    init {
        token = application.getSharedPreferences("task-app", Context.MODE_PRIVATE).getString("auth_token", null)
        if (token != null) {
            syncDeviceToken()
            refresh()
        }
    }

    fun pageTitle() = when (view) { "my_tasks" -> "My tasks"; "assigned" -> "Assigned by me"; "all" -> "All tasks"; else -> "Task dashboard" }
    fun selectView(next: String) {
        error = null
        view = next
        refresh()
    }

    fun login(username: String, password: String) {
        scope.launch {
            loading = true; error = null
            try {
                val result = taskApi(API_BASE_URL).login(LoginRequest(username, password))
                token = result.token
                getApplication<Application>().getSharedPreferences("task-app", Context.MODE_PRIVATE).edit().putString("auth_token", result.token).apply()
                syncDeviceToken()
                refresh()
                loadStaff()
            } catch (e: Exception) {
                error = e.message ?: "Unable to sign in"
            } finally {
                loading = false
            }
        }
    }

    fun loadStaff() {
        scope.launch {
            val authToken = token ?: return@launch
            try {
                val result = taskApi(API_BASE_URL, authToken).staff()
                staff = result.staff
                roles = result.roles
                error = null
            } catch (e: HttpException) {
                val errorBody = e.response()?.errorBody()?.string()
                Log.e("TaskViewModel", "Staff API HTTP ${e.code()} Body: $errorBody")
                
                // Parse the error message from the server response if it exists
                val serverErrorMessage = try {
                    val json = JSONObject(errorBody ?: "")
                    json.optString("error", "")
                } catch (_: Exception) { "" }

                if (e.code() == 401) {
                    logout()
                } else {
                    error = if (serverErrorMessage.isNotBlank()) {
                        serverErrorMessage
                    } else if (e.code() == 500) {
                        "Server error (500). Please ensure 'staff_roles' table exists in your database."
                    } else {
                        "Unable to load staff list (HTTP ${e.code()})."
                    }
                }
            } catch (e: Exception) {
                Log.e("TaskViewModel", "Staff API parsing/network error", e)
                error = "Unable to load staff list. Check server connection."
            }
        }
    }

    fun refresh() {
        scope.launch {
            val authToken = token ?: return@launch
            loading = true
            error = null
            try {
                val api = taskApi(API_BASE_URL, authToken)
                if (view == "dashboard") {
                    dashboard = api.dashboard()
                    tasks = dashboard?.tasks ?: emptyList()
                } else {
                    tasks = api.tasks(view, search).tasks
                }
            } catch (e: HttpException) {
                if (e.code() == 401) logout() else error = "Task API error ${e.code()}"
            } catch (e: Exception) {
                error = e.message ?: "Unable to load tasks"
            } finally {
                loading = false
            }
        }
    }

    private fun syncDeviceToken() {
        val authToken = token ?: return
        FirebaseMessaging.getInstance().token.addOnSuccessListener { fcmToken ->
            getApplication<Application>().getSharedPreferences("task-app", Context.MODE_PRIVATE).edit().putString("fcm_token", fcmToken).apply()
            scope.launch {
                try {
                    taskApi(API_BASE_URL, authToken).deviceToken(DeviceTokenRequest(fcmToken))
                } catch (e: HttpException) {
                    error = "Notification setup failed on server (HTTP ${e.code()})"
                } catch (e: Exception) {
                    error = "Notification setup failed. Check the server connection."
                }
            }
        }.addOnFailureListener { error = "Firebase setup is incomplete. Install the real google-services.json for this app." }
    }

    fun openTask(id: Int) { scope.launch { error = null; try { selected = taskApi(API_BASE_URL, token).task(id).task } catch (e: Exception) { error = e.message } } }
    fun updateStatus(id: Int, status: String, progress: Int) { scope.launch { try { selected = taskApi(API_BASE_URL, token).status(id, StatusRequest(status, progress)).task; refresh() } catch (e: Exception) { error = e.message } } }
    fun sendMessage(id: Int, message: String) { scope.launch { try { taskApi(API_BASE_URL, token).message(id, MessageRequest(message)); openTask(id) } catch (e: Exception) { error = e.message } } }
    fun createTask(title: String, description: String, assignee: Int, roleId: Int?, deadline: String) { scope.launch { try { taskApi(API_BASE_URL, token).create(CreateTaskRequest(title, description, assignee, roleId, null, "medium", deadline, null, null, null)); creating = false; refresh() } catch (e: Exception) { error = e.message } } }
    fun logout() { token = null; dashboard = null; tasks = emptyList(); selected = null; creating = false; error = null; getApplication<Application>().getSharedPreferences("task-app", Context.MODE_PRIVATE).edit().remove("auth_token").apply() }
}