package bd.com.medimine.tasks

import okhttp3.OkHttpClient
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import retrofit2.http.*

data class LoginRequest(
    val username: String,
    val password: String
)

data class LoginResponse(
    val token: String,
    val user: User
)

data class User(
    val id: Int,
    val name: String,
    val email: String?,
    val image: String?
)

data class TaskHistory(
    val action_type: String?,
    val action_description: String?,
    val name: String?,
    val surname: String?,
    val created_at: String?
)

data class TaskMessage(
    val message: String?,
    val message_type: String?,
    val name: String?,
    val surname: String?,
    val created_at: String?
)

data class Task(
    val id: Int,
    val task_id: String,
    val task_title: String,
    val task_description: String?,
    val status: String? = "not_started",
    val priority: String? = "medium",
    val progress: Int? = 0,
    val deadline: String?,
    val assigned_by_name: String?,
    val assigned_to_name: String?,
    val history: List<TaskHistory>? = null,
    val messages: List<TaskMessage>? = null
)

data class TaskList(
    val tasks: List<Task> = emptyList()
)

data class Dashboard(
    val statistics: Map<String, Int> = emptyMap(),
    val tasks: List<Task> = emptyList(),
    val user: User,
    val staff_id: Int? = null,
    val count: Int? = null
)

data class MyTaskList(
    val staff_id: Int,
    val count: Int,
    val tasks: List<Task> = emptyList()
)

data class TaskResponse(
    val task: Task
)

data class MessageRequest(
    val message: String,
    val is_issue: Boolean = false
)

data class StatusRequest(
    val status: String,
    val progress: Int
)

data class CreateTaskRequest(
    val task_title: String,
    val task_description: String,
    val assigned_to: Int,
    val role_id: Int?,
    val department_id: Int?,
    val priority: String,
    val deadline: String,
    val task_type: String?,
    val category: String?,
    val estimated_hours: Double?
)

data class DeviceTokenRequest(
    val token: String
)

data class PermittedRole(
    val id: Int,
    val name: String? = null
)

data class StaffMember(
    val id: Int,
    val name: String? = "",
    val surname: String? = "",
    val email: String? = null,
    val role_id: Int? = null,
    val role_name: String? = null
)

data class StaffList(
    val staff: List<StaffMember> = emptyList(),
    val roles: List<PermittedRole> = emptyList()
)

interface TaskApi {
    @POST("api/task/login")
    suspend fun login(@Body request: LoginRequest): LoginResponse

    @GET("api/task/dashboard")
    suspend fun dashboard(): Dashboard

    @GET("api/task/tasks")
    suspend fun tasks(
        @Query("view") view: String? = null,
        @Query("search") search: String? = null
    ): TaskList

    @GET("api/task/my-tasks")
    suspend fun myTasks(@Query("search") search: String? = null): MyTaskList

    @GET("api/task/staff")
    suspend fun staff(): StaffList

    @POST("api/task/tasks/create")
    suspend fun create(@Body request: CreateTaskRequest): TaskResponse

    @GET("api/task/tasks/{id}")
    suspend fun task(@Path("id") id: Int): TaskResponse

    @PATCH("api/task/tasks/{id}/status")
    suspend fun status(
        @Path("id") id: Int,
        @Body request: StatusRequest
    ): TaskResponse

    @POST("api/task/tasks/{id}/messages")
    suspend fun message(
        @Path("id") id: Int,
        @Body request: MessageRequest
    ): Map<String, String>

    @POST("api/task/device-token")
    suspend fun deviceToken(@Body request: DeviceTokenRequest): Map<String, String>
}

fun taskApi(baseUrl: String, token: String? = null): TaskApi {
    val client = OkHttpClient.Builder().addInterceptor { chain ->
        val builder = chain.request().newBuilder()
        builder.addHeader("Accept", "application/json")
        if (!token.isNullOrBlank()) {
            val authHeader = if (token.startsWith("Bearer ")) token else "Bearer $token"
            builder.addHeader("Authorization", authHeader)
        }
        chain.proceed(builder.build())
    }.build()

    val formattedBaseUrl = if (baseUrl.endsWith("/")) baseUrl else "$baseUrl/"

    return Retrofit.Builder()
        .baseUrl(formattedBaseUrl)
        .client(client)
        .addConverterFactory(GsonConverterFactory.create())
        .build()
        .create(TaskApi::class.java)
}