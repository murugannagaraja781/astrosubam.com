package com.astrosubam.astrosubam_app.kundli

import androidx.compose.foundation.Canvas
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.geometry.Offset
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp

private val EmeraldNight = Color(0xFF031713)
private val ForestSurface = Color(0xFF06261F)
private val SolarYellow = Color(0xFFFACC15)
private val MintText = Color(0xFFA7F3D0)
private val RetroRose = Color(0xFFFDA4AF)

private val SignsTamil = listOf(
    "மேஷம்", "ரிஷபம்", "மிதுனம்", "கடகம்", "சிம்மம்", "கன்னி",
    "துலாம்", "விருச்சிகம்", "தனுசு", "மகரம்", "கும்பம்", "மீனம்"
)
private val SignsEnglish = listOf(
    "Aries", "Taurus", "Gemini", "Cancer", "Leo", "Virgo",
    "Libra", "Scorpio", "Sagittarius", "Capricorn", "Aquarius", "Pisces"
)

private val PlanetLabelsTa = mapOf(
    "Ascendant" to "லக்", "Sun" to "சூரி", "Moon" to "சந்", "Mars" to "செவ்", "Mercury" to "புத",
    "Jupiter" to "குரு", "Venus" to "சுக்", "Saturn" to "சனி", "Rahu" to "ராகு", "Ketu" to "கேது"
)
private val PlanetLabelsEn = mapOf(
    "Ascendant" to "Asc", "Sun" to "Sun", "Moon" to "Moon", "Mars" to "Mars", "Mercury" to "Mer",
    "Jupiter" to "Jup", "Venus" to "Ven", "Saturn" to "Sat", "Rahu" to "Rahu", "Ketu" to "Ketu"
)

data class KattamCellPlanet(
    val name: String,
    val signIndex: Int,
    val isRetrograde: Boolean
)

@Composable
fun SouthIndianKundliScreen(
    request: ChartRequest,
    useTamil: Boolean = true
) {
    var chart by remember { mutableStateOf<FullChartResponse?>(null) }
    var isLoading by remember { mutableStateOf(true) }
    var errorMsg by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(request) {
        isLoading = true
        errorMsg = null
        try {
            chart = RetrofitChartClient.service.getFullChart(request)
        } catch (e: Exception) {
            errorMsg = e.localizedMessage ?: "Failed to load chart"
        } finally {
            isLoading = false
        }
    }

    Column(
        modifier = Modifier
            .fillMaxSize()
            .background(EmeraldNight)
            .verticalScroll(rememberScrollState())
            .padding(14.dp),
        verticalArrangement = Arrangement.spacedBy(16.dp)
    ) {
        if (isLoading) {
            Box(Modifier.fillMaxWidth().padding(40.dp), contentAlignment = Alignment.Center) {
                CircularProgressIndicator(color = SolarYellow)
            }
        } else if (errorMsg != null) {
            Text("Error: $errorMsg", color = RetroRose, fontSize = 14.sp)
        } else {
            val data = chart ?: return@Column

            SouthIndianKattamGrid(
                title = if (useTamil) "ராசி கட்டம் / Rasi" else "Rasi Chart (D1)",
                subtitle = "${data.meta.date} ${data.meta.time}\n${data.meta.ayanamsaType} Ayanamsa",
                planets = data.planets.map { KattamCellPlanet(it.name, it.signIndex, it.isRetrograde) },
                useTamil = useTamil
            )

            SouthIndianKattamGrid(
                title = if (useTamil) "நவாம்சம் / Navamsa" else "Navamsa Chart (D9)",
                subtitle = "D9 Divisional\n${data.meta.ayanamsaType}",
                planets = data.navamsa.planets.map { KattamCellPlanet(it.name, it.signIndex, it.isRetrograde) },
                useTamil = useTamil
            )

            // Panchanga & Current Dasha Card
            Card(
                colors = CardDefaults.cardColors(containerColor = ForestSurface),
                shape = RoundedCornerShape(14.dp),
                modifier = Modifier.fillMaxWidth().border(1.dp, Color(0xFF0E4035), RoundedCornerShape(14.dp))
            ) {
                Column(Modifier.padding(14.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                    Text("Panchanga & Dasha", color = SolarYellow, fontWeight = FontWeight.Bold, fontSize = 14.sp)
                    Text("Tithi: ${data.panchanga.tithi}", color = Color.White, fontSize = 12.sp)
                    Text("Nakshatra: ${data.panchanga.nakshatra} (Pada ${data.panchanga.nakshatraPada})", color = MintText, fontSize = 12.sp)
                    Text("Yoga: ${data.panchanga.yoga} • Karana: ${data.panchanga.karana}", color = MintText, fontSize = 12.sp)
                    Text("Current Mahadasha: ${data.dasha.currentMahadasha}", color = SolarYellow, fontWeight = FontWeight.SemiBold, fontSize = 12.sp)
                }
            }
        }
    }
}

@Composable
fun SouthIndianKattamGrid(
    title: String,
    subtitle: String,
    planets: List<KattamCellPlanet>,
    useTamil: Boolean = true
) {
    val grouped = remember(planets) { planets.groupBy { it.signIndex } }
    val lagnaSignIndex = remember(planets) {
        planets.firstOrNull { it.name == "Ascendant" }?.signIndex ?: -1
    }

    // Clockwise 4x4 layout:
    // Row 0: [11, 0, 1, 2]
    // Row 1: [10, CENTER, 3]
    // Row 2: [9,  CENTER, 4]
    // Row 3: [8, 7, 6, 5]
    Column(
        modifier = Modifier
            .fillMaxWidth()
            .background(EmeraldNight, RoundedCornerShape(10.dp))
            .border(2.dp, SolarYellow, RoundedCornerShape(10.dp))
    ) {
        // Row 1
        Row(Modifier.fillMaxWidth().height(IntrinsicSize.Min)) {
            listOf(11, 0, 1, 2).forEach { signIdx ->
                KattamSignBox(signIdx, grouped[signIdx].orEmpty(), signIdx == lagnaSignIndex, useTamil, Modifier.weight(1f))
            }
        }
        // Middle Rows 2 & 3 with merged 2x2 center box
        Row(Modifier.fillMaxWidth().height(164.dp)) {
            Column(Modifier.weight(1f).fillMaxHeight()) {
                KattamSignBox(10, grouped[10].orEmpty(), 10 == lagnaSignIndex, useTamil, Modifier.weight(1f).fillMaxWidth())
                KattamSignBox(9, grouped[9].orEmpty(), 9 == lagnaSignIndex, useTamil, Modifier.weight(1f).fillMaxWidth())
            }
            Box(
                modifier = Modifier
                    .weight(2f)
                    .fillMaxHeight()
                    .background(ForestSurface)
                    .border(0.75.dp, SolarYellow.copy(alpha = 0.45f)),
                contentAlignment = Alignment.Center
            ) {
                Column(horizontalAlignment = Alignment.CenterHorizontally, modifier = Modifier.padding(8.dp)) {
                    Text(title, color = SolarYellow, fontWeight = FontWeight.ExtraBold, fontSize = 14.sp, textAlign = TextAlign.Center)
                    Spacer(Modifier.height(4.dp))
                    Text(subtitle, color = MintText, fontSize = 11.sp, textAlign = TextAlign.Center)
                }
            }
            Column(Modifier.weight(1f).fillMaxHeight()) {
                KattamSignBox(3, grouped[3].orEmpty(), 3 == lagnaSignIndex, useTamil, Modifier.weight(1f).fillMaxWidth())
                KattamSignBox(4, grouped[4].orEmpty(), 4 == lagnaSignIndex, useTamil, Modifier.weight(1f).fillMaxWidth())
            }
        }
        // Row 4
        Row(Modifier.fillMaxWidth().height(IntrinsicSize.Min)) {
            listOf(8, 7, 6, 5).forEach { signIdx ->
                KattamSignBox(signIdx, grouped[signIdx].orEmpty(), signIdx == lagnaSignIndex, useTamil, Modifier.weight(1f))
            }
        }
    }
}

@Composable
private fun KattamSignBox(
    signIndex: Int,
    planets: List<KattamCellPlanet>,
    isLagna: Boolean,
    useTamil: Boolean,
    modifier: Modifier = Modifier
) {
    val signName = if (useTamil) SignsTamil[signIndex] else SignsEnglish[signIndex]
    val bgColor = if (isLagna) SolarYellow.copy(alpha = 0.14f) else Color(0xFF041E17)
    val borderColor = if (isLagna) SolarYellow else SolarYellow.copy(alpha = 0.45f)

    Box(
        modifier = modifier
            .defaultMinSize(minHeight = 82.dp)
            .background(bgColor)
            .border(if (isLagna) 1.5.dp else 0.75.dp, borderColor)
            .padding(5.dp)
    ) {
        if (isLagna) {
            Canvas(modifier = Modifier.size(18.dp).align(Alignment.TopStart)) {
                drawLine(color = SolarYellow, start = Offset(0f, size.height), end = Offset(size.width, 0f), strokeWidth = 3f)
            }
        }
        Column(verticalArrangement = Arrangement.spacedBy(3.dp)) {
            Text(
                text = signName,
                color = MintText,
                fontSize = 9.sp,
                fontWeight = FontWeight.SemiBold,
                maxLines = 1,
                overflow = TextOverflow.Ellipsis
            )
            planets.forEach { p ->
                val baseLabel = if (useTamil) (PlanetLabelsTa[p.name] ?: p.name) else (PlanetLabelsEn[p.name] ?: p.name)
                val suffix = if (p.isRetrograde && p.name != "Rahu" && p.name != "Ketu" && p.name != "Ascendant") {
                    if (useTamil) " (வ)" else " (R)"
                } else ""
                val textColor = when {
                    p.name == "Ascendant" -> SolarYellow
                    p.isRetrograde -> RetroRose
                    else -> Color.White
                }
                Text(
                    text = "$baseLabel$suffix",
                    color = textColor,
                    fontSize = 11.sp,
                    fontWeight = FontWeight.Bold,
                    maxLines = 1
                )
            }
        }
    }
}
