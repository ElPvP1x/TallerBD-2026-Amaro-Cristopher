<?php // Inicio de sesión: la escena dibujada con SVG y CSS ?>
                <!-- ===== Escena: un mostrador de préstamos al anochecer (todo dibujado con SVG y CSS) ===== -->
                <div class="capas" aria-hidden="true">

                    <!-- Capa 1: pared, ventana con luz azul y el haz de luz -->
                    <div class="capa fondo" style="--k:6">
                        <svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice">
                            <defs>
                                <linearGradient id="fPared" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1e2238"/><stop offset=".7" stop-color="#171826"/><stop offset="1" stop-color="#12121b"/></linearGradient>
                                <linearGradient id="fCielo" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a3470"/><stop offset=".55" stop-color="#5a6bc4"/><stop offset="1" stop-color="#b9bfec"/></linearGradient>
                                <linearGradient id="fHaz" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a5b4ff" stop-opacity=".26"/><stop offset="1" stop-color="#a5b4ff" stop-opacity="0"/></linearGradient>
                                <filter id="fBlur" x="-3%" y="-3%" width="106%" height="106%"><feGaussianBlur stdDeviation="3"/></filter>
                            </defs>
                            <g filter="url(#fBlur)"><rect width="1600" height="900" fill="url(#fPared)"/>
                            <rect x="590" y="70" width="440" height="330" rx="6" fill="#0e0f18"/>
                            <rect x="600" y="80" width="420" height="310" fill="url(#fCielo)"/>
                            <!-- Ciudad lejana con ventanas encendidas -->
                            <g fill="#1a1f3f">
                                <rect x="600" y="330" width="40" height="60"/><rect x="644" y="300" width="34" height="90"/><rect x="682" y="342" width="50" height="48"/>
                                <rect x="736" y="288" width="30" height="102"/><rect x="770" y="318" width="46" height="72"/><rect x="820" y="296" width="36" height="94"/>
                                <rect x="860" y="336" width="52" height="54"/><rect x="916" y="306" width="32" height="84"/><rect x="952" y="330" width="68" height="60"/>
                            </g>
                            <g fill="#ffe9b0" opacity=".8">
                                <?php for ($i = 0; $i < 26; $i++): ?>
                                    <rect x="<?= 606 + ($i * 37) % 400 ?>" y="<?= 312 + ($i * 23) % 70 ?>" width="3" height="4"/>
                                <?php endfor; ?>
                            </g>
                            <g fill="#fff" opacity=".22" class="bokeh">
                                <circle cx="700" cy="250" r="18"/><circle cx="880" cy="270" r="26"/><circle cx="960" cy="230" r="14"/><circle cx="640" cy="215" r="10"/>
                            </g>
                            <rect x="805" y="80" width="10" height="310" fill="#0e0f18"/>
                            <rect x="600" y="232" width="420" height="8" fill="#0e0f18"/>
                            <rect x="582" y="396" width="456" height="14" rx="3" fill="#232740"/>
                            <polygon points="600,410 1020,410 1240,900 400,900" fill="url(#fHaz)"/></g>
                        </svg>
                    </div>

                    <!-- Capa 2: estante con equipo y casilleros numerados -->
                    <div class="capa medio" style="--k:14">
                        <svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice">
                            <defs>
                                <linearGradient id="mPuerta" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2a2f48"/><stop offset="1" stop-color="#1b1e30"/></linearGradient>
                                <linearGradient id="mCaja" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2c314b"/><stop offset="1" stop-color="#1d2033"/></linearGradient>
                                <filter id="mBlur" x="-3%" y="-3%" width="106%" height="106%"><feGaussianBlur stdDeviation="1.3"/></filter>
                            </defs>
                            <g filter="url(#mBlur)">
                            <!-- Estante metálico -->
                            <rect x="70" y="150" width="12" height="410" rx="3" fill="#2b2f46"/><rect x="500" y="150" width="12" height="410" rx="3" fill="#2b2f46"/>
                            <g fill="#2f3450"><rect x="70" y="288" width="442" height="8"/><rect x="70" y="418" width="442" height="8"/><rect x="70" y="548" width="442" height="8"/><rect x="70" y="158" width="442" height="8"/></g>
                            <g stroke="#3b4160" stroke-width="1" fill="url(#mCaja)">
                                <rect x="100" y="214" width="112" height="74" rx="4"/><rect x="226" y="236" width="86" height="52" rx="4"/>
                                <rect x="330" y="262" width="120" height="26" rx="3"/><rect x="336" y="240" width="108" height="22" rx="3"/>
                                <rect x="98" y="346" width="124" height="72" rx="4"/><rect x="240" y="366" width="96" height="52" rx="4"/><rect x="352" y="330" width="116" height="88" rx="4"/>
                                <rect x="104" y="478" width="104" height="70" rx="4"/><rect x="224" y="456" width="132" height="92" rx="4"/><rect x="372" y="488" width="96" height="60" rx="4"/>
                            </g>
                            <g fill="#cfd3ee" opacity=".7">
                                <rect x="120" y="250" width="52" height="14" rx="2"/><rect x="240" y="262" width="40" height="12" rx="2"/><rect x="118" y="384" width="56" height="14" rx="2"/>
                                <rect x="372" y="380" width="50" height="14" rx="2"/><rect x="246" y="500" width="54" height="14" rx="2"/><rect x="124" y="518" width="44" height="12" rx="2"/>
                            </g>
                            <!-- Casilleros -->
                            <?php for ($f = 0; $f < 3; $f++): for ($c = 0; $c < 4; $c++):
                                $x = 1060 + $c * 118; $y = 175 + $f * 128; $n = $f * 4 + $c + 1;
                                $ocupado = in_array($n, [2, 5, 6, 11], true); ?>
                                <g transform="translate(<?= $x ?> <?= $y ?>)">
                                    <rect width="108" height="118" rx="5" fill="url(#mPuerta)" stroke="#3a4060"/>
                                    <path d="M16 16h76M16 24h76M16 32h76" stroke="#fff" stroke-opacity=".06" stroke-width="3" stroke-linecap="round"/>
                                    <rect x="36" y="86" width="36" height="7" rx="3.5" fill="#0e0f18"/>
                                    <rect x="10" y="100" width="30" height="11" rx="2" fill="#cfd3ee" opacity=".75"/>
                                    <circle cx="94" cy="105" r="4" fill="<?= $ocupado ? '#5266eb' : '#2c3048' ?>"<?= $ocupado ? ' class="led" style="animation-delay:-' . ($n * 0.7) . 's"' : '' ?>/>
                                </g>
                            <?php endfor; endfor; ?>
                            </g>
                        </svg>
                    </div>

                    <!-- Capa 3: el escritorio con laptop, proyector, hoja de préstamo, etiquetas y lámpara -->
                    <div class="capa escritorio" style="--k:26">
                        <svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice">
                            <defs>
                                <linearGradient id="eMesa" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a2e43"/><stop offset=".35" stop-color="#1c1f30"/><stop offset="1" stop-color="#10111a"/></linearGradient>
                                <linearGradient id="ePantalla" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1b2763"/><stop offset="1" stop-color="#34459f"/></linearGradient>
                                <linearGradient id="eCuerpo" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#363b55"/><stop offset="1" stop-color="#232638"/></linearGradient>
                                <linearGradient id="eLuz" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffd9a1" stop-opacity=".55"/><stop offset="1" stop-color="#ffd9a1" stop-opacity="0"/></linearGradient>
                                <radialGradient id="ePozo"><stop offset="0" stop-color="#ffd9a1" stop-opacity=".34"/><stop offset="1" stop-color="#ffd9a1" stop-opacity="0"/></radialGradient>
                                <radialGradient id="eHalo"><stop offset="0" stop-color="#6f82ff" stop-opacity=".4"/><stop offset="1" stop-color="#6f82ff" stop-opacity="0"/></radialGradient>
                                <linearGradient id="eClip" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#9ca1b8"/><stop offset=".5" stop-color="#e3e6f2"/><stop offset="1" stop-color="#8a8fa8"/></linearGradient>
                                <filter id="eDifuso" x="-30%" y="-100%" width="160%" height="300%"><feGaussianBlur stdDeviation="9"/></filter>
                                <filter id="eVetas"><feTurbulence type="fractalNoise" baseFrequency="0.003 0.2" numOctaves="3" seed="4"/><feColorMatrix values="0 0 0 0 .55  0 0 0 0 .6  0 0 0 0 .85  .7 0 0 0 -.2"/></filter>
                            </defs>

                            <!-- Superficie de la mesa -->
                            <rect x="0" y="558" width="1600" height="342" fill="url(#eMesa)"/>
                            <rect x="0" y="558" width="1600" height="342" filter="url(#eVetas)" opacity=".5"/>
                            <rect x="0" y="556" width="1600" height="3" fill="#fff" opacity=".12"/>
                            <rect x="0" y="559" width="1600" height="26" fill="#000" opacity=".28"/>
                            <ellipse cx="760" cy="640" rx="460" ry="70" fill="#a5b4ff" opacity=".06" filter="url(#eDifuso)"/>

                            <!-- Proyector -->
                            <ellipse cx="820" cy="790" rx="110" ry="14" fill="#000" opacity=".55" filter="url(#eDifuso)"/>
                            <g transform="translate(730 706)">
                                <rect width="180" height="78" rx="14" fill="url(#eCuerpo)" stroke="#444a68"/>
                                <rect x="8" y="6" width="164" height="10" rx="5" fill="#fff" opacity=".07"/>
                                <circle cx="50" cy="42" r="24" fill="#0b0c14" stroke="#4a5070" stroke-width="2"/>
                                <circle cx="50" cy="42" r="15" fill="#1d2763"/>
                                <circle cx="44" cy="36" r="5" fill="#fff" opacity=".5"/>
                                <path d="M104 24v40M116 24v40M128 24v40M140 24v40M152 24v40" stroke="#0b0c14" stroke-width="4" stroke-linecap="round" opacity=".8"/>
                                <circle cx="160" cy="14" r="3.5" fill="#5266eb"/>
                                <rect x="20" y="78" width="26" height="6" rx="2" fill="#10111a"/><rect x="134" y="78" width="26" height="6" rx="2" fill="#10111a"/>
                            </g>

                            <!-- Laptop abierta -->
                            <ellipse cx="450" cy="862" rx="290" ry="22" fill="#000" opacity=".6" filter="url(#eDifuso)"/>
                            <ellipse cx="450" cy="740" rx="230" ry="120" fill="url(#eHalo)"/>
                            <g>
                                <rect x="282" y="640" width="336" height="190" rx="10" fill="#0d0e16" stroke="#3d4262" stroke-width="1.5"/>
                                <rect x="294" y="652" width="312" height="166" rx="4" fill="url(#ePantalla)"/>
                                <g fill="#fff">
                                    <rect x="308" y="664" width="90" height="9" rx="4.5" opacity=".75"/>
                                    <rect x="308" y="684" width="68" height="40" rx="5" opacity=".14"/><rect x="384" y="684" width="68" height="40" rx="5" opacity=".14"/>
                                    <rect x="460" y="684" width="68" height="40" rx="5" opacity=".14"/><rect x="536" y="684" width="56" height="40" rx="5" opacity=".14"/>
                                    <rect x="318" y="696" width="22" height="14" rx="3" opacity=".6"/><rect x="394" y="696" width="22" height="14" rx="3" opacity=".6"/>
                                    <rect x="470" y="696" width="22" height="14" rx="3" opacity=".6"/><rect x="546" y="696" width="22" height="14" rx="3" opacity=".6"/>
                                    <rect x="308" y="740" width="284" height="3" rx="1.5" opacity=".2"/>
                                    <rect x="308" y="754" width="120" height="5" rx="2.5" opacity=".5"/><rect x="452" y="754" width="60" height="5" rx="2.5" opacity=".3"/><rect x="540" y="752" width="46" height="9" rx="4.5" fill="#7d8cff" opacity=".9"/>
                                    <rect x="308" y="772" width="140" height="5" rx="2.5" opacity=".4"/><rect x="452" y="772" width="70" height="5" rx="2.5" opacity=".3"/><rect x="540" y="770" width="46" height="9" rx="4.5" opacity=".3"/>
                                    <rect x="308" y="790" width="100" height="5" rx="2.5" opacity=".4"/><rect x="452" y="790" width="80" height="5" rx="2.5" opacity=".3"/><rect x="540" y="788" width="46" height="9" rx="4.5" fill="#7d8cff" opacity=".9"/>
                                </g>
                                <polygon points="240,830 660,830 706,878 196,878" fill="url(#eCuerpo)" stroke="#474d6c"/>
                                <polygon points="196,878 706,878 706,886 196,886" fill="#171826"/>
                                <g fill="#10111a" opacity=".85">
                                    <?php for ($r = 0; $r < 4; $r++): for ($k = 0; $k < 13; $k++):
                                        $y = 839 + $r * 9; $ancho = 8 + $r * 1.2; $x = 262 + $k * ($ancho + 5.4) - $r * 6; ?>
                                        <rect x="<?= round($x, 1) ?>" y="<?= $y ?>" width="<?= round($ancho + 14, 1) ?>" height="6" rx="1.5" transform="skewX(0)"/>
                                    <?php endfor; endfor; ?>
                                </g>
                                <rect x="400" y="868" width="100" height="7" rx="3" fill="#10111a" opacity=".6"/>
                            </g>

                            <!-- Hoja de préstamo en un portapapeles -->
                            <ellipse cx="1110" cy="900" rx="170" ry="26" fill="#000" opacity=".55" filter="url(#eDifuso)"/>
                            <g transform="translate(1100 770) rotate(-5)">
                                <rect x="-150" y="-170" width="300" height="360" rx="10" fill="#262a3e" stroke="#3b4160"/>
                                <rect x="-132" y="-140" width="264" height="316" rx="3" fill="#ebe7dc"/>
                                <rect x="-132" y="-140" width="264" height="316" rx="3" fill="url(#eLuz)" opacity=".18"/>
                                <rect x="-46" y="-186" width="92" height="40" rx="8" fill="url(#eClip)" stroke="#6c718c"/>
                                <rect x="-26" y="-176" width="52" height="8" rx="4" fill="#5b6079" opacity=".6"/>
                                <g font-family="'Courier New', monospace" fill="#2a2d3d">
                                    <text x="-114" y="-112" font-size="15" font-weight="700" letter-spacing="1.5">HOJA DE PRÉSTAMO</text>
                                    <text x="68" y="-112" font-size="11" fill="#7a7d90">N.º 0042</text>
                                    <path d="M-114 -100h228" stroke="#2a2d3d" stroke-width="1.4"/>
                                    <text x="-114" y="-76" font-size="10.5" fill="#6f7286">EQUIPO</text>
                                    <text x="-114" y="-30" font-size="10.5" fill="#6f7286">SOLICITANTE</text>
                                    <text x="-114" y="16" font-size="10.5" fill="#6f7286">DEVOLUCIÓN</text>
                                    <text x="-114" y="62" font-size="10.5" fill="#6f7286">ENTREGA</text>
                                </g>
                                <g stroke="#9a9aa8" stroke-width="1"><path d="M-114 -52h228M-114 -6h228M-114 40h228M-114 86h228"/></g>
                                <g font-family="'Segoe Script','Bradley Hand','Comic Sans MS',cursive" fill="#26358f" font-size="18">
                                    <text x="-108" y="-58">LAP-001 · Dell</text>
                                    <text x="-108" y="-12">Laura Méndez</text>
                                    <text x="-108" y="34">15 / 12 / 2026</text>
                                </g>
                                <path d="M-104 128c14-26 22 8 34-8s14-20 28-2 20 8 32-10 18 4 32-6" fill="none" stroke="#26358f" stroke-width="2" stroke-linecap="round"/>
                                
                            </g>

                            <!-- Etiquetas de equipo sobre la mesa -->
                            <g transform="translate(790 858) rotate(9)">
                                <ellipse cx="4" cy="34" rx="56" ry="9" fill="#000" opacity=".5" filter="url(#eDifuso)"/>
                                <path d="M-70 14c-26-6-40-26-66-18" fill="none" stroke="#8c91ad" stroke-width="2.2"/>
                                <rect x="-62" y="-4" width="122" height="52" rx="9" fill="#d9dcea" stroke="#9ea3bd"/>
                                <circle cx="-48" cy="22" r="5" fill="#171826"/>
                                <rect x="-62" y="-4" width="10" height="52" rx="5" fill="#5266eb"/>
                                <text x="-32" y="19" font-family="'Segoe UI',Arial,sans-serif" font-size="17" font-weight="700" fill="#1d2033">PRY-002</text>
                                <text x="-32" y="37" font-family="'Segoe UI',Arial,sans-serif" font-size="11" fill="#5b607a">Proyector</text>
                            </g>
                            <g transform="translate(1290 872) rotate(-8)">
                                <ellipse cx="4" cy="34" rx="56" ry="9" fill="#000" opacity=".5" filter="url(#eDifuso)"/>
                                <path d="M62 14c26-6 44-24 70-16" fill="none" stroke="#8c91ad" stroke-width="2.2"/>
                                <rect x="-62" y="-4" width="122" height="52" rx="9" fill="#d9dcea" stroke="#9ea3bd"/>
                                <circle cx="46" cy="22" r="5" fill="#171826"/>
                                <rect x="50" y="-4" width="10" height="52" rx="5" fill="#5266eb"/>
                                <text x="-50" y="19" font-family="'Segoe UI',Arial,sans-serif" font-size="17" font-weight="700" fill="#1d2033">KIT-001</text>
                                <text x="-50" y="37" font-family="'Segoe UI',Arial,sans-serif" font-size="11" fill="#5b607a">Kit Arduino</text>
                            </g>

                            <!-- Lámpara de escritorio y su cono de luz -->
                            <ellipse cx="1470" cy="770" rx="70" ry="12" fill="#000" opacity=".55" filter="url(#eDifuso)"/>
                            <ellipse cx="1470" cy="766" rx="46" ry="9" fill="#2a2e45" stroke="#474d6c"/>
                            <path d="M1470 762 1420 590 1330 470" fill="none" stroke="#3a3f5a" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M1470 762 1420 590 1330 470" fill="none" stroke="#fff" stroke-opacity=".12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            
                            <path d="M1252 470 1356 438 1384 500 1262 516Z" fill="#2c3048" stroke="#4a5070"/>
                            <path d="M1262 516 1384 500 1372 512 1268 524Z" fill="#ffd9a1" opacity=".9"/>
                        </svg>
                        <!-- Solo lo que se anima (se repinta poco porque no lleva filtros ni sombras) -->
                        <svg class="animado" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice">
                            <defs>
                                <linearGradient id="oLuz" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffd9a1" stop-opacity=".55"/><stop offset="1" stop-color="#ffd9a1" stop-opacity="0"/></linearGradient>
                                <radialGradient id="oPozo"><stop offset="0" stop-color="#ffd9a1" stop-opacity=".34"/><stop offset="1" stop-color="#ffd9a1" stop-opacity="0"/></radialGradient>
                            </defs>
                            <g class="luz-lampara">
                                <polygon points="1262,500 1362,470 1060,900 1560,900" fill="url(#oLuz)" opacity=".55"/>
                                <ellipse cx="1290" cy="840" rx="300" ry="58" fill="url(#oPozo)"/>
                            </g>
                            <g transform="translate(1100 770) rotate(-5)">
                                <g class="sello" transform="translate(52 60) rotate(-14)">
                                    <rect x="-66" y="-22" width="132" height="44" rx="6" fill="none" stroke="#3f52d9" stroke-width="3.5"/>
                                    <text x="0" y="9" text-anchor="middle" font-family="'Segoe UI',Arial,sans-serif" font-size="25" font-weight="800" letter-spacing="2" fill="#3f52d9">DEVUELTO</text>
                                </g>
                            </g>
                        </svg>                    </div>

                    <!-- Capa 4: etiquetas colgantes en primer plano, desenfocadas y en movimiento -->
                    <div class="capa frente" style="--k:46">
                        <div class="colgantes">
                            <div class="colgante uno">
                                <svg viewBox="0 0 120 250"><path d="M60 0V30" stroke="#9298b8" stroke-width="3"/><rect x="2" y="26" width="116" height="176" rx="14" fill="#d9dcea"/><rect x="2" y="26" width="116" height="16" rx="8" fill="#5266eb"/><circle cx="60" cy="56" r="8" fill="#171826"/><text x="60" y="130" text-anchor="middle" font-family="'Segoe UI',Arial,sans-serif" font-size="25" font-weight="700" fill="#1d2033">LAP-003</text></svg>
                            </div>
                            <div class="colgante dos">
                                <svg viewBox="0 0 100 190"><path d="M50 0V24" stroke="#9298b8" stroke-width="3"/><rect x="2" y="20" width="96" height="140" rx="12" fill="#d9dcea"/><circle cx="50" cy="46" r="7" fill="#171826"/><text x="50" y="104" text-anchor="middle" font-family="'Segoe UI',Arial,sans-serif" font-size="20" font-weight="700" fill="#1d2033">CAM-001</text></svg>
                            </div>
                        </div>
                    </div>

                    <div class="polvo" aria-hidden="true"></div>
                </div>

                <div class="grano"></div>
                <div class="vineta"></div>
                <div class="velo"></div>
                <div class="velo-scroll"></div>
