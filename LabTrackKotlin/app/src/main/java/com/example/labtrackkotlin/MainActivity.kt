
package com.example.labtrackkotlin

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp

private val Navy = Color(0xFF08085B)
private val Cyan = Color(0xFF08BFE8)
private val Canvas = Color(0xFFF5F8FC)
private val Green = Color(0xFF22A06B)

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        setContent {
            LabTrackScreen()
        }
    }
}

@Composable
fun LabTrackScreen() {
    Surface(
        modifier = Modifier.fillMaxSize(),
        color = Canvas
    ) {
        Column(
            modifier = Modifier
                .fillMaxSize()
                .padding(20.dp),
            horizontalAlignment = Alignment.CenterHorizontally
        ) {
            Spacer(modifier = Modifier.height(28.dp))

            Text(
                text = "LAB-TRACK",
                fontSize = 30.sp,
                fontWeight = FontWeight.Bold,
                color = Navy
            )

            Text(
                text = "Sistema de seguimiento odontológico",
                fontSize = 14.sp,
                color = Color.Gray
            )

            Spacer(modifier = Modifier.height(28.dp))

            Card(
                modifier = Modifier.fillMaxWidth(),
                shape = RoundedCornerShape(18.dp),
                colors = CardDefaults.cardColors(
                    containerColor = Color.White
                )
            ) {
                Column(
                    modifier = Modifier.padding(20.dp)
                ) {
                    Text(
                        text = "ORDEN DE LABORATORIO",
                        color = Cyan,
                        fontSize = 13.sp,
                        fontWeight = FontWeight.Bold
                    )

                    Spacer(modifier = Modifier.height(12.dp))

                    Text(
                        text = "LT-001",
                        color = Navy,
                        fontSize = 26.sp,
                        fontWeight = FontWeight.Bold
                    )

                    Spacer(modifier = Modifier.height(18.dp))

                    InfoRow("Paciente", "Valentina Rojas")
                    InfoRow("Trabajo", "Corona dental")
                    InfoRow("Odontólogo", "Dr. Santiago Mora")
                    InfoRow("Laboratorio", "LAB-TRACK")

                    Spacer(modifier = Modifier.height(20.dp))

                    Text(
                        text = "Estado del trabajo",
                        fontWeight = FontWeight.Bold,
                        color = Navy,
                        fontSize = 17.sp
                    )

                    Spacer(modifier = Modifier.height(10.dp))

                    Row(
                        modifier = Modifier.fillMaxWidth(),
                        horizontalArrangement = Arrangement.SpaceBetween
                    ) {
                        Text(
                            text = "Fabricación",
                            color = Green,
                            fontWeight = FontWeight.Bold
                        )
                        Text(
                            text = "58%",
                            color = Navy,
                            fontWeight = FontWeight.Bold
                        )
                    }

                    Spacer(modifier = Modifier.height(8.dp))

                    LinearProgressIndicator(
                        progress = { 0.58f },
                        modifier = Modifier
                            .fillMaxWidth()
                            .height(10.dp),
                        color = Cyan,
                        trackColor = Color(0xFFE4EAF2)
                    )

                    Spacer(modifier = Modifier.height(20.dp))

                    Text(
                        text = "Tu trabajo se encuentra en proceso de fabricación.",
                        color = Color.DarkGray,
                        fontSize = 14.sp
                    )
                }
            }

            Spacer(modifier = Modifier.height(22.dp))

            Text(
                text = "LAB-TRACK",
                color = Navy,
                fontWeight = FontWeight.Bold,
                fontSize = 16.sp
            )

            Text(
                text = "Tecnología para el seguimiento de trabajos odontológicos",
                color = Color.Gray,
                fontSize = 12.sp
            )
        }
    }
}

@Composable
fun InfoRow(label: String, value: String) {
    Row(
        modifier = Modifier
            .fillMaxWidth()
            .padding(vertical = 7.dp),
        horizontalArrangement = Arrangement.SpaceBetween
    ) {
        Text(
            text = label,
            color = Color.Gray,
            fontSize = 13.sp
        )

        Text(
            text = value,
            color = Navy,
            fontSize = 13.sp,
            fontWeight = FontWeight.SemiBold
        )
    }
}
