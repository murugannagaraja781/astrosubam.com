package com.astrosubam.astrosubam_app.kundli

import com.google.gson.annotations.SerializedName
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import retrofit2.http.Body
import retrofit2.http.POST

data class ChartRequest(
    val date: String,
    val time: String,
    val lat: Double = 13.0827,
    val lng: Double = 80.2707,
    val timezone: Double = 5.5,
    val ayanamsa: String = "Lahiri"
)

data class FullChartResponse(
    val ok: Boolean = true,
    val meta: ChartMeta = ChartMeta(),
    val planets: List<PlanetPosition> = emptyList(),
    val navamsa: NavamsaData = NavamsaData(),
    val panchanga: PanchangaData = PanchangaData(),
    val dasha: DashaData = DashaData()
)

data class ChartMeta(
    val date: String = "",
    val time: String = "",
    val utc: String = "",
    val julianDay: Double = 0.0,
    val ayanamsaType: String = "Lahiri",
    val ayanamsaDeg: Double = 0.0
)

data class PlanetPosition(
    val name: String,
    val longitude: Double,
    val degreeFormatted: String,
    val signIndex: Int,
    val signName: String,
    val signNameTa: String = "",
    val house: Int,
    val nakshatra: String,
    val nakshatraTa: String = "",
    val nakshatraPada: Int,
    val signLord: String,
    val starLord: String,
    val subLord: String,
    val isRetrograde: Boolean = false,
    val isCombust: Boolean = false
)

data class NavamsaData(
    val planets: List<NavamsaPlanet> = emptyList()
)

data class NavamsaPlanet(
    val name: String,
    val signIndex: Int,
    val signName: String,
    val signNameTa: String = "",
    val isRetrograde: Boolean = false
)

data class PanchangaData(
    val tithi: String = "",
    val nakshatra: String = "",
    val nakshatraTa: String = "",
    val nakshatraPada: Int = 1,
    val yoga: String = "",
    val karana: String = ""
)

data class DashaData(
    val currentMahadasha: String = "",
    val birthBalanceYears: Double = 0.0,
    val mahadashas: List<MahadashaItem> = emptyList()
)

data class MahadashaItem(
    val lord: String,
    val years: Double,
    val startYear: Int,
    val endYear: Int
)

interface AstroChartApiService {
    @POST("api/charts/full")
    suspend fun getFullChart(@Body request: ChartRequest): FullChartResponse
}

object RetrofitChartClient {
    private const val BASE_URL = "https://astrosubam.com/"

    val service: AstroChartApiService by lazy {
        Retrofit.Builder()
            .baseUrl(BASE_URL)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
            .create(AstroChartApiService::class.java)
    }
}
