<?php

namespace App\Support;

class SiteCatalog
{
    /**
     * Grupos em que as soluções são exibidas, na ordem da página /solucoes.
     *
     * @var array<int, string>
     */
    public const SERVICE_GROUPS = ['presence', 'service', 'automation', 'systems', 'mentoring'];

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function products(string $locale = 'pt_BR'): array
    {
        $whatsappBase = 'https://wa.me/5512982184879?text=';

        return [
            [
                'slug' => 'agenda-clinic',
                'name' => 'Agenda Clinic',
                'badge' => 'Health-Tech',
                'website' => 'https://agendaclinic.com',
                'tagline' => self::pick($locale, [
                    'pt_BR' => 'A plataforma completa para gestão de clínicas e profissionais de saúde com IA',
                    'es' => 'La plataforma completa para gestion de clinicas y profesionales de salud con IA',
                    'en' => 'The complete platform for clinic and healthcare professional management with AI',
                ]),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Sistema #1 em agendamento médico do Brasil. Atendimento automático 24/7 via WhatsApp e Instagram com agentes de IA, calendário inteligente, CRM, prontuário, financeiro e API REST. Mais de 100 profissionais já confiam.',
                    'es' => 'Sistema #1 en agendamiento médico de Brasil. Atencion automatica 24/7 via WhatsApp e Instagram con agentes de IA, calendario inteligente, CRM, historial, finanzas y API REST. Mas de 100 profesionales ya confian.',
                    'en' => 'The #1 medical scheduling system in Brazil. 24/7 automated service via WhatsApp and Instagram with AI agents, smart calendar, CRM, EMR, finance and REST API. Trusted by over 5,000 healthcare professionals.',
                ]),
                'logo' => '/images/logotipo-agendaclinic.png',
                'cover' => '/images/logotipo-agendaclinic.png',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, quero conhecer o Agenda Clinic!'),
                'features' => [
                    [
                        'icon' => 'CalendarDays',
                        'title' => self::pick($locale, ['pt_BR' => 'Calendario inteligente drag & drop', 'es' => 'Calendario inteligente drag & drop', 'en' => 'Smart drag & drop calendar']),
                        'description' => self::pick($locale, ['pt_BR' => 'Agendas por profissional ou exame, kanban, datas indisponíveis e reagendamento em massa.', 'es' => 'Agendas por profesional o examen, kanban, fechas no disponibles y reagendamiento masivo.', 'en' => 'Agendas per professional or exam, kanban, blocked dates and bulk rescheduling.']),
                    ],
                    [
                        'icon' => 'Bot',
                        'title' => self::pick($locale, ['pt_BR' => 'Agente de IA 24/7 no WhatsApp e Instagram', 'es' => 'Agente de IA 24/7 en WhatsApp e Instagram', 'en' => '24/7 AI agent on WhatsApp and Instagram']),
                        'description' => self::pick($locale, ['pt_BR' => 'Agendamento conversacional, confirmação de consultas, triagem e respostas personalizadas que reduzem faltas em ate 60%.', 'es' => 'Agendamiento conversacional, confirmaciones, triaje y respuestas personalizadas que reducen faltas hasta 60%.', 'en' => 'Conversational booking, appointment confirmation, triage and personalized replies that cut no-shows by up to 60%.']),
                    ],
                    [
                        'icon' => 'Users',
                        'title' => self::pick($locale, ['pt_BR' => 'CRM, kanban de leads e campanhas', 'es' => 'CRM, kanban de leads y campanas', 'en' => 'CRM, lead kanban and campaigns']),
                        'description' => self::pick($locale, ['pt_BR' => 'Pipelines personalizáveis, automações, tags e campanhas de marketing para captar e fidelizar pacientes.', 'es' => 'Pipelines personalizables, automatizaciones, tags y campanas para captar y fidelizar pacientes.', 'en' => 'Custom pipelines, automations, tags and marketing campaigns to attract and retain patients.']),
                    ],
                    [
                        'icon' => 'MessageCircle',
                        'title' => self::pick($locale, ['pt_BR' => 'Lembretes multicanal automáticos', 'es' => 'Recordatorios multicanal automaticos', 'en' => 'Multichannel automated reminders']),
                        'description' => self::pick($locale, ['pt_BR' => 'WhatsApp, e-mail e SMS com 24h e 2h de antecedência, templates personalizáveis e SMTP próprio.', 'es' => 'WhatsApp, email y SMS con 24h y 2h de antelacion, plantillas personalizables y SMTP propio.', 'en' => 'WhatsApp, email and SMS sent 24h and 2h ahead, custom templates and your own SMTP.']),
                    ],
                    [
                        'icon' => 'FileText',
                        'title' => self::pick($locale, ['pt_BR' => 'Cadastro de pacientes e exames', 'es' => 'Registro de pacientes y examenes', 'en' => 'Patient and exam records']),
                        'description' => self::pick($locale, ['pt_BR' => 'Base de dados completa de pacientes, especialistas, exames personalizados, planos de saúde e metodos de pagamento.', 'es' => 'Base completa de pacientes, especialistas, examenes personalizados, planes de salud y metodos de pago.', 'en' => 'Full database of patients, specialists, custom exams, health plans and payment methods.']),
                    ],
                    [
                        'icon' => 'Webhook',
                        'title' => self::pick($locale, ['pt_BR' => 'API REST, webhooks e tokens', 'es' => 'API REST, webhooks y tokens', 'en' => 'REST API, webhooks and tokens']),
                        'description' => self::pick($locale, ['pt_BR' => 'Integre com qualquer sistema via API documentada, receba eventos em tempo real e gere tokens seguros.', 'es' => 'Integra con cualquier sistema via API documentada, recibe eventos en tiempo real y genera tokens seguros.', 'en' => 'Integrate with any system via documented API, receive real-time events and generate secure tokens.']),
                    ],
                ],
                'metrics' => [
                    ['label' => self::pick($locale, ['pt_BR' => 'Profissionais usando', 'es' => 'Profesionales usando', 'en' => 'Professionals using']), 'value' => '100+'],
                    ['label' => self::pick($locale, ['pt_BR' => 'Redução de faltas', 'es' => 'Reduccion de faltas', 'en' => 'No-show reduction']), 'value' => '-60%'],
                    ['label' => self::pick($locale, ['pt_BR' => 'Horas economizadas/semana', 'es' => 'Horas ahorradas/semana', 'en' => 'Hours saved per week']), 'value' => '15h'],
                    ['label' => self::pick($locale, ['pt_BR' => 'Satisfação dos clientes', 'es' => 'Satisfaccion de clientes', 'en' => 'Customer satisfaction']), 'value' => '98%'],
                ],
                'tech' => ['Laravel', 'Vue', 'WhatsApp Cloud API', 'Instagram API', 'OpenAI', 'n8n', 'API REST'],
                'useCases' => [
                    self::pick($locale, ['pt_BR' => 'Clínicas médicas, odontológicas e veterinárias', 'es' => 'Clinicas medicas, odontologicas y veterinarias', 'en' => 'Medical, dental and veterinary clinics']),
                    self::pick($locale, ['pt_BR' => 'Centros de exames e diagnóstico por imagem', 'es' => 'Centros de examenes y diagnostico por imagen', 'en' => 'Exam and diagnostic imaging centers']),
                    self::pick($locale, ['pt_BR' => 'Profissionais autonomos (psicologos, fisio, esteticistas)', 'es' => 'Profesionales autonomos (psicologos, fisio, esteticistas)', 'en' => 'Independent professionals (psychologists, physio, aesthetics)']),
                    self::pick($locale, ['pt_BR' => 'Operadoras de saúde com multiplas unidades', 'es' => 'Operadoras de salud con multiples unidades', 'en' => 'Healthcare operators with multiple branches']),
                ],
                'integrations' => ['WhatsApp Business', 'Instagram Direct', 'n8n', 'Google Calendar', 'API REST', 'Webhooks'],
                'pricingNote' => self::pick($locale, [
                    'pt_BR' => '30 dias gratis. Planos sob consulta para profissionais autonomos e clínicas premium.',
                    'es' => '30 dias gratis. Planes bajo consulta para profesionales autonomos y clinicas premium.',
                    'en' => '30-day free trial. Plans on request for independents and premium clinics.',
                ]),
                'process' => [
                    ['title' => self::pick($locale, ['pt_BR' => 'Onboarding em 5 minutos', 'es' => 'Onboarding en 5 minutos', 'en' => '5-minute onboarding']), 'description' => self::pick($locale, ['pt_BR' => 'Crie sua conta, importe pacientes e comece a agendar.', 'es' => 'Crea tu cuenta, importa pacientes y empieza a agendar.', 'en' => 'Create your account, import patients and start scheduling.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Configuração guiada', 'es' => 'Configuracion guiada', 'en' => 'Guided setup']), 'description' => self::pick($locale, ['pt_BR' => 'Especialistas, exames, horários, planos e metodos de pagamento personalizados.', 'es' => 'Especialistas, examenes, horarios, planes y metodos de pago personalizados.', 'en' => 'Specialists, exams, hours, plans and custom payment methods.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Agente de IA ativo', 'es' => 'Agente de IA activo', 'en' => 'AI agent live']), 'description' => self::pick($locale, ['pt_BR' => 'Conecte WhatsApp e Instagram e ative agendamento automático 24/7.', 'es' => 'Conecta WhatsApp e Instagram y activa agendamiento automatico 24/7.', 'en' => 'Connect WhatsApp and Instagram and turn on 24/7 automated booking.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Suporte contínuo', 'es' => 'Soporte continuo', 'en' => 'Ongoing support']), 'description' => self::pick($locale, ['pt_BR' => 'Acompanhamento dedicado, treinamento e evolução constante do produto.', 'es' => 'Acompanamiento dedicado, formacion y evolucion constante del producto.', 'en' => 'Dedicated follow-up, training and continuous product evolution.'])],
                ],
            ],
            [
                'slug' => 'ibox-delivery',
                'name' => 'iBox Delivery',
                'badge' => 'Food-Tech',
                'website' => 'https://ibox.delivery',
                'tagline' => self::pick($locale, [
                    'pt_BR' => 'Sistema inteligente de delivery multicategoria com apps iOS e Android',
                    'es' => 'Sistema inteligente de delivery multicategoria con apps iOS y Android',
                    'en' => 'Smart multi-category delivery system with native iOS and Android apps',
                ]),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Plataforma de delivery completa para restaurantes, mercados, pet shops, bebidas, sorvetes e muito mais. Apps nativos para clientes e motoboys, painel de gestão em tempo real e integrações prontas para escalar seu negócio.',
                    'es' => 'Plataforma de delivery completa para restaurantes, mercados, pet shops, bebidas, helados y mas. Apps nativas para clientes y mensajeros, panel de gestion en tiempo real e integraciones listas para escalar tu negócio.',
                    'en' => 'Full delivery platform for restaurants, supermarkets, pet shops, beverages, ice cream and more. Native apps for customers and couriers, real-time management dashboard and ready integrations to scale your business.',
                ]),
                'logo' => '/images/logotipo-iboxdelivery.jpg',
                'cover' => '/images/logotipo-iboxdelivery.jpg',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, quero conhecer o iBox Delivery!'),
                'seoTitle' => self::pick($locale, [
                    'pt_BR' => 'iBox Delivery: sistema de delivery próprio, mesas e comandas | WMST',
                    'es' => 'iBox Delivery: sistema de delivery propio, mesas y comandas | WMST',
                    'en' => 'iBox Delivery: own delivery system, tables and order tabs | WMST',
                ]),
                'seoDescription' => self::pick($locale, [
                    'pt_BR' => 'Venda direto, sem depender só de marketplace: cardápio digital, pedidos pelo WhatsApp, mesas e comandas num painel só. Cardápio importado por IA em menos de 1 minuto.',
                    'es' => 'Vende directo, sin depender solo de marketplaces: menú digital, pedidos por WhatsApp, mesas y comandas en un solo panel. Menú importado por IA en menos de 1 minuto.',
                    'en' => 'Sell direct without relying only on marketplaces: digital menu, WhatsApp orders, tables and order tabs in one panel. Menu imported by AI in under 1 minute.',
                ]),
                'features' => [
                    ['icon' => 'Sparkles', 'title' => self::pick($locale, ['pt_BR' => 'Cardápio importado por IA', 'es' => 'Menú importado por IA', 'en' => 'AI menu import']), 'description' => self::pick($locale, ['pt_BR' => 'Um agente de IA monta seu cardápio em menos de 1 minuto, sem cadastrar item por item.', 'es' => 'Un agente de IA arma tu menú en menos de 1 minuto, sin cargar ítem por ítem.', 'en' => 'An AI agent builds your menu in under 1 minute, no item-by-item setup.'])],
                    ['icon' => 'UtensilsCrossed', 'title' => self::pick($locale, ['pt_BR' => 'Controle de mesas e comandas', 'es' => 'Control de mesas y comandas', 'en' => 'Tables and order tabs']), 'description' => self::pick($locale, ['pt_BR' => 'Gestão do salão e módulo de comandas no mesmo painel do delivery.', 'es' => 'Gestión del salón y módulo de comandas en el mismo panel del delivery.', 'en' => 'Dining room management and order tabs in the same panel as delivery.'])],
                    ['icon' => 'Smartphone', 'title' => self::pick($locale, ['pt_BR' => 'Apps nativos iOS e Android', 'es' => 'Apps nativas iOS y Android', 'en' => 'Native iOS and Android apps']), 'description' => self::pick($locale, ['pt_BR' => 'App publicado na Apple Store e Google Play, com push notifications e experiência mobile-first.', 'es' => 'App publicada en Apple Store y Google Play, con push notifications y experiencia mobile-first.', 'en' => 'App live on Apple Store and Google Play, with push notifications and mobile-first experience.'])],
                    ['icon' => 'LayoutGrid', 'title' => self::pick($locale, ['pt_BR' => 'Multi-categoria', 'es' => 'Multi-categoria', 'en' => 'Multi-category']), 'description' => self::pick($locale, ['pt_BR' => 'Restaurantes, mercados, pet shops, bebidas, sorvetes, farmácias e qualquer outro segmento de delivery.', 'es' => 'Restaurantes, mercados, pet shops, bebidas, helados, farmacias y cualquier otro segmento de delivery.', 'en' => 'Restaurants, supermarkets, pet shops, beverages, ice cream, pharmacies and any other delivery segment.'])],
                    ['icon' => 'Bike', 'title' => self::pick($locale, ['pt_BR' => 'App e painel para motoboys', 'es' => 'App y panel para mensajeros', 'en' => 'Courier app and dashboard']), 'description' => self::pick($locale, ['pt_BR' => 'Roteirização otimizada, rastreio em tempo real e gestão de comissões.', 'es' => 'Ruteo optimizado, rastreo en tiempo real y gestion de comisiones.', 'en' => 'Optimized routing, live tracking and commission management.'])],
                    ['icon' => 'CreditCard', 'title' => self::pick($locale, ['pt_BR' => 'Pagamentos integrados (Pix, cartão, voucher)', 'es' => 'Pagos integrados (Pix, tarjeta, voucher)', 'en' => 'Integrated payments (Pix, card, voucher)']), 'description' => self::pick($locale, ['pt_BR' => 'Antifraude, conciliação automática e split de pagamento entre lojistas.', 'es' => 'Antifraude, conciliacion automatica y split de pago entre comercios.', 'en' => 'Anti-fraud, automatic reconciliation and payment split between merchants.'])],
                    ['icon' => 'Megaphone', 'title' => self::pick($locale, ['pt_BR' => 'Marketing e fidelidade', 'es' => 'Marketing y fidelidad', 'en' => 'Marketing and loyalty']), 'description' => self::pick($locale, ['pt_BR' => 'Cupons, cashback, push notifications e campanhas segmentadas para reter clientes.', 'es' => 'Cupones, cashback, push notifications y campanas segmentadas para retener clientes.', 'en' => 'Coupons, cashback, push notifications and segmented campaigns to retain customers.'])],
                    ['icon' => 'BarChart3', 'title' => self::pick($locale, ['pt_BR' => 'Painel de gestão em tempo real', 'es' => 'Panel de gestion en tiempo real', 'en' => 'Real-time management panel']), 'description' => self::pick($locale, ['pt_BR' => 'Dashboards de pedidos, faturamento, performance de motoboys e relatórios por loja.', 'es' => 'Dashboards de pedidos, facturacion, performance de mensajeros y reportes por tienda.', 'en' => 'Order, revenue, courier performance dashboards and per-store reports.'])],
                ],
                'metrics' => [
                    ['label' => self::pick($locale, ['pt_BR' => 'Aumento médio de ticket', 'es' => 'Aumento medio de ticket', 'en' => 'Average ticket lift']), 'value' => '+32%'],
                    ['label' => self::pick($locale, ['pt_BR' => 'Tempo médio de entrega', 'es' => 'Tiempo medio de entrega', 'en' => 'Average delivery time']), 'value' => '28min'],
                    ['label' => self::pick($locale, ['pt_BR' => 'Lojistas ativos', 'es' => 'Comercios activos', 'en' => 'Active merchants']), 'value' => '80+'],
                    ['label' => self::pick($locale, ['pt_BR' => 'PWA por lojas', 'es' => 'PWA por tiendas', 'en' => 'PWA per stores']), 'value' => 'Aplicativo'],
                ],
                'tech' => ['Laravel', 'Vue', 'Flutter', 'Pix', 'Mapbox', 'Push Notifications', 'Apple Store', 'Google Play'],
                'useCases' => [
                    self::pick($locale, ['pt_BR' => 'Restaurantes, hamburguerias, pizzarias e dark kitchens', 'es' => 'Restaurantes, hamburgueserias, pizzerias y dark kitchens', 'en' => 'Restaurants, burger shops, pizzerias and dark kitchens']),
                    self::pick($locale, ['pt_BR' => 'Mercados, hortifruti e adegas', 'es' => 'Mercados, hortifruti y bodegas', 'en' => 'Supermarkets, produce stores and wine shops']),
                    self::pick($locale, ['pt_BR' => 'Pet shops, farmácias e lojas de conveniência', 'es' => 'Pet shops, farmacias y tiendas de conveniencia', 'en' => 'Pet shops, pharmacies and convenience stores']),
                    self::pick($locale, ['pt_BR' => 'Marketplaces regionais e shoppings de bairro', 'es' => 'Marketplaces regionales y shoppings de barrio', 'en' => 'Regional marketplaces and neighborhood hubs']),
                ],
                'integrations' => ['Pix', 'Cartão de crédito/débito', 'Mapbox', 'WhatsApp', 'Push Notifications', 'Apple Pay', 'Google Pay'],
                'pricingNote' => self::pick($locale, [
                    'pt_BR' => 'Comece a vender pela plataforma iBox; white-label com a sua marca é opcional. Planos sob consulta conforme volume de pedidos.',
                    'es' => 'Empieza a vender por la plataforma iBox; white-label con tu marca es opcional. Planes bajo consulta según volumen de pedidos.',
                    'en' => 'Start selling on the iBox platform; white-label with your own brand is optional. Pricing on request based on order volume.',
                ]),
                'process' => [
                    ['title' => self::pick($locale, ['pt_BR' => 'Cadastro e personalização', 'es' => 'Registro y personalizacion', 'en' => 'Sign-up and personalization']), 'description' => self::pick($locale, ['pt_BR' => 'Configuramos sua marca, categorias, taxas e região de entrega.', 'es' => 'Configuramos tu marca, categorias, tasas y region de entrega.', 'en' => 'We set up your brand, categories, fees and delivery area.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Cadastro de lojas e produtos', 'es' => 'Registro de tiendas y productos', 'en' => 'Store and product setup']), 'description' => self::pick($locale, ['pt_BR' => 'Importação de cardápios, modificadores e políticas de cada lojista.', 'es' => 'Importacion de menus, modificadores y politicas de cada comercio.', 'en' => 'Menu import, modifiers and policies for each merchant.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Apps publicados nas lojas', 'es' => 'Apps publicadas en las tiendas', 'en' => 'Apps live on stores']), 'description' => self::pick($locale, ['pt_BR' => 'Lancamos seu app cliente e motoboy nativos na Apple Store e Google Play.', 'es' => 'Lanzamos tu app de cliente y mensajero nativas en Apple Store y Google Play.', 'en' => 'We launch your native customer and courier apps on Apple Store and Google Play.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Operação e marketing', 'es' => 'Operacion y marketing', 'en' => 'Operation and marketing']), 'description' => self::pick($locale, ['pt_BR' => 'Suporte 24/7, campanhas de aquisição, fidelidade e relatórios contínuos.', 'es' => 'Soporte 24/7, campanas de adquisicion, fidelidad y reportes continuos.', 'en' => '24/7 support, acquisition and loyalty campaigns and continuous reports.'])],
                ],
            ],
            [
                'slug' => 'conecta',
                'name' => 'Conecta',
                'badge' => 'Marketing-Tech',
                'website' => 'https://conecta.wmst.com.br',
                'tagline' => self::pick($locale, [
                    'pt_BR' => 'Automação de Instagram para agências e empresas multi-conta',
                    'es' => 'Automatizacion de Instagram para agencias y empresas multi-cuenta',
                    'en' => 'Instagram automation for agencies and multi-account companies',
                ]),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Plataforma multi-tenant para gerenciar várias contas de Instagram em um só painel: OAuth oficial, envio de mensagens, posts, stories, reações, webhooks em tempo real e API REST completa para integrar com chatbots e CRMs.',
                    'es' => 'Plataforma multi-tenant para gestionar varias cuentas de Instagram en un solo panel: OAuth oficial, envio de mensajes, posts, stories, reacciones, webhooks en tiempo real y API REST completa para integrar con chatbots y CRMs.',
                    'en' => 'Multi-tenant platform to manage multiple Instagram accounts from a single panel: official OAuth, message sending, posts, stories, reactions, real-time webhooks and a complete REST API to integrate with chatbots and CRMs.',
                ]),
                'logo' => '/images/logotipo-conecta.png',
                'cover' => '/images/logotipo-conecta.png',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, quero conhecer o Conecta!'),
                'features' => [
                    ['icon' => 'Building2', 'title' => self::pick($locale, ['pt_BR' => 'Multi-tenancy avancado', 'es' => 'Multi-tenancy avanzado', 'en' => 'Advanced multi-tenancy']), 'description' => self::pick($locale, ['pt_BR' => 'Gerencie multiplas agências e clientes com dados totalmente isolados em um só painel.', 'es' => 'Gestiona multiples agencias y clientes con datos totalmente aislados en un solo panel.', 'en' => 'Manage multiple agencies and clients with fully isolated data from a single dashboard.'])],
                    ['icon' => 'Instagram', 'title' => self::pick($locale, ['pt_BR' => 'Integração oficial com Instagram', 'es' => 'Integracion oficial con Instagram', 'en' => 'Official Instagram integration']), 'description' => self::pick($locale, ['pt_BR' => 'OAuth, envio de DMs, posts, stories, stickers, reações e gerenciamento de perfis via API oficial.', 'es' => 'OAuth, envio de DMs, posts, stories, stickers, reacciones y gestion de perfiles via API oficial.', 'en' => 'OAuth, DM sending, posts, stories, stickers, reactions and profile management via official API.'])],
                    ['icon' => 'Code', 'title' => self::pick($locale, ['pt_BR' => 'API RESTful documentada', 'es' => 'API RESTful documentada', 'en' => 'Documented RESTful API']), 'description' => self::pick($locale, ['pt_BR' => 'Endpoints completos para integração com sistemas externos, automações e chatbots.', 'es' => 'Endpoints completos para integracion con sistemas externos, automatizaciones y chatbots.', 'en' => 'Complete endpoints for integration with external systems, automations and chatbots.'])],
                    ['icon' => 'Webhook', 'title' => self::pick($locale, ['pt_BR' => 'Webhooks em tempo real', 'es' => 'Webhooks en tiempo real', 'en' => 'Real-time webhooks']), 'description' => self::pick($locale, ['pt_BR' => 'Receba notificações automáticas sobre novas mensagens, comentários e eventos da conta.', 'es' => 'Recibe notificaciones automaticas sobre nuevos mensajes, comentarios y eventos de la cuenta.', 'en' => 'Get automatic notifications about new messages, comments and account events.'])],
                    ['icon' => 'KeyRound', 'title' => self::pick($locale, ['pt_BR' => 'Tokens de acesso seguros', 'es' => 'Tokens de acceso seguros', 'en' => 'Secure access tokens']), 'description' => self::pick($locale, ['pt_BR' => 'Gere tokens revogaveis para integrar com segurança outros sistemas e ferramentas.', 'es' => 'Genera tokens revocables para integrar con seguridad otros sistemas y herramientas.', 'en' => 'Issue revocable tokens to securely integrate other systems and tools.'])],
                    ['icon' => 'LayoutDashboard', 'title' => self::pick($locale, ['pt_BR' => 'Dashboard personalizável', 'es' => 'Dashboard personalizable', 'en' => 'Personalized dashboard']), 'description' => self::pick($locale, ['pt_BR' => 'Painéis por agência e por conta Instagram, visualização de tokens, webhooks e métricas.', 'es' => 'Paneles por agencia y cuenta Instagram, visualizacion de tokens, webhooks y metricas.', 'en' => 'Per-agency and per-account dashboards, token, webhook and metric visualization.'])],
                ],
                'metrics' => [
                    ['label' => self::pick($locale, ['pt_BR' => 'Postagem Automática', 'es' => 'Publicacion automatica', 'en' => 'Automated posting']), 'value' => 'IA'],
                    ['label' => self::pick($locale, ['pt_BR' => 'Trial gratuito', 'es' => 'Trial gratis', 'en' => 'Free trial']), 'value' => '7-30 dias'],
                    ['label' => self::pick($locale, ['pt_BR' => 'API & Webhooks', 'es' => 'API y Webhooks', 'en' => 'API & Webhooks']), 'value' => '100%'],
                ],
                'tech' => ['Laravel', 'Vue', 'Instagram Graph API', 'OAuth 2.0', 'API REST', 'Webhooks', 'Multi-tenant'],
                'useCases' => [
                    self::pick($locale, ['pt_BR' => 'Agencias de marketing gerenciando varios clientes', 'es' => 'Agencias de marketing gestionando varios clientes', 'en' => 'Marketing agencies managing multiple clients']),
                    self::pick($locale, ['pt_BR' => 'Empresas com multiplas marcas e contas Instagram', 'es' => 'Empresas con multiples marcas y cuentas Instagram', 'en' => 'Companies with multiple brands and Instagram accounts']),
                    self::pick($locale, ['pt_BR' => 'Desenvolvedores criando chatbots e integrações próprias', 'es' => 'Desarrolladores creando chatbots e integraciones propias', 'en' => 'Developers building chatbots and custom integrations']),
                    self::pick($locale, ['pt_BR' => 'SaaS que precisam de Instagram embedado no produto', 'es' => 'SaaS que necesitan Instagram embebido en el producto', 'en' => 'SaaS that need Instagram embedded in their product']),
                ],
                'integrations' => ['Instagram Graph API', 'OAuth 2.0', 'Webhooks', 'API REST', 'n8n', 'Zapier', 'CRMs externos'],
                'pricingNote' => self::pick($locale, [
                    'pt_BR' => 'A partir de R$ 98,99/mes por conta. 30 dias de teste gratis sem compromisso.',
                    'es' => 'Desde R$ 98,99/mes por cuenta. 30 dias de prueba gratis sin compromiso.',
                    'en' => 'Starting at R$ 98.99/month per account. 30-day free trial, no commitment.',
                ]),
                'process' => [
                    ['title' => self::pick($locale, ['pt_BR' => 'Cadastre sua agência', 'es' => 'Registra tu agencia', 'en' => 'Sign up your agency']), 'description' => self::pick($locale, ['pt_BR' => 'Crie a conta da agência e adicione seus clientes em poucos cliques.', 'es' => 'Crea la cuenta de la agencia y anade tus clientes en pocos clics.', 'en' => 'Create the agency account and add your clients in a few clicks.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Conecte contas Instagram', 'es' => 'Conecta cuentas Instagram', 'en' => 'Connect Instagram accounts']), 'description' => self::pick($locale, ['pt_BR' => 'Autorize via OAuth oficial e o sistema gerencia tokens, refresh e permissoes.', 'es' => 'Autoriza via OAuth oficial y el sistema gestiona tokens, refresh y permisos.', 'en' => 'Authorize via official OAuth and the system handles tokens, refresh and permissions.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Configure webhooks e tokens', 'es' => 'Configura webhooks y tokens', 'en' => 'Configure webhooks and tokens']), 'description' => self::pick($locale, ['pt_BR' => 'Aponte os webhooks para o seu CRM e gere tokens para integrações seguras.', 'es' => 'Apunta los webhooks a tu CRM y genera tokens para integraciones seguras.', 'en' => 'Point webhooks at your CRM and issue tokens for secure integrations.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Automatize o atendimento', 'es' => 'Automatiza la atencion', 'en' => 'Automate engagement']), 'description' => self::pick($locale, ['pt_BR' => 'Use a API para enviar mensagens, responder DMs e publicar conteúdo programado.', 'es' => 'Usa la API para enviar mensajes, responder DMs y publicar contenido programado.', 'en' => 'Use the API to send messages, reply to DMs and publish scheduled content.'])],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function services(string $locale = 'pt_BR'): array
    {
        $whatsappBase = 'https://wa.me/5512982184879?text=';

        return [
            [
                'slug' => 'criacao-de-sites-e-landing-pages',
                'icon' => 'LayoutTemplate',
                'group' => 'presence',
                'title' => self::pick($locale, ['pt_BR' => 'Criação de Sites e Landing Pages', 'es' => 'Creación de sitios web y landing pages', 'en' => 'Websites and landing pages']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Rápidos, otimizados para o Google e feitos para converter', 'es' => 'Rápidos, optimizados para Google y hechos para convertir', 'en' => 'Fast, search-friendly and built to convert']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Sites institucionais e landing pages em código próprio, leves e com SEO técnico, integrados ao WhatsApp e às ferramentas de análise. Se você já tem um site em WordPress, Wix ou outro construtor, avaliamos e melhoramos o que existe.',
                    'es' => 'Sitios institucionales y landing pages en código propio, livianos y con SEO técnico, integrados a WhatsApp y a las herramientas de análisis. Si ya tienes un sitio en WordPress, Wix u otro constructor, lo evaluamos y lo mejoramos.',
                    'en' => 'Company websites and landing pages built in custom code, lightweight and with technical SEO, integrated with WhatsApp and analytics. If you already have a WordPress, Wix or other builder site, we review and improve it.',
                ]),
                'badge' => self::pick($locale, ['pt_BR' => 'Código próprio + SEO', 'es' => 'Código propio + SEO', 'en' => 'Custom code + SEO']),
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de um orçamento de site ou landing page'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Layout exclusivo, responsivo e alinhado à sua marca', 'es' => 'Diseño exclusivo, responsivo y alineado a tu marca', 'en' => 'Exclusive, responsive layout aligned with your brand']),
                    self::pick($locale, ['pt_BR' => 'SEO técnico: velocidade, dados estruturados e sitemap', 'es' => 'SEO técnico: velocidad, datos estructurados y sitemap', 'en' => 'Technical SEO: speed, structured data and sitemap']),
                    self::pick($locale, ['pt_BR' => 'Integração com WhatsApp, Google Analytics e Meta Pixel', 'es' => 'Integración con WhatsApp, Google Analytics y Meta Pixel', 'en' => 'WhatsApp, Google Analytics and Meta Pixel integration']),
                    self::pick($locale, ['pt_BR' => 'Domínio, hospedagem e HTTPS configurados', 'es' => 'Dominio, hosting y HTTPS configurados', 'en' => 'Domain, hosting and HTTPS configured']),
                    self::pick($locale, ['pt_BR' => 'Avaliação e melhoria de sites existentes (WordPress, Wix e outros)', 'es' => 'Evaluación y mejora de sitios existentes (WordPress, Wix y otros)', 'en' => 'Review and improvement of existing sites (WordPress, Wix and others)']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Criação de Sites e Landing Pages Profissionais | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Sites e landing pages rápidos, com SEO técnico e integração com WhatsApp e Google Analytics. Feitos em código próprio para carregar rápido e converter mais.'),
                'faq' => self::faq($locale, [
                    ['Quanto tempo leva para criar um site ou uma landing page?', 'Depende do número de páginas, do conteúdo e das integrações. O prazo é definido na proposta, depois de uma conversa rápida sobre o projeto.'],
                    ['Por que fazer o site em código próprio e não em um construtor?', 'Um site em código próprio carrega mais rápido, não depende de plugins e pode ser otimizado em cada detalhe para o Google, o que ajuda no SEO e na conversão. Construtores prontos são uma boa opção quando você precisa editar tudo sozinho, e também trabalhamos com eles.'],
                    ['Vocês melhoram um site que eu já tenho?', 'Sim. Avaliamos velocidade, SEO, textos e pontos de contato, e propomos melhorias no site atual ou uma nova versão, conforme o que trouxer mais resultado.'],
                    ['O site vem integrado ao WhatsApp e ao Google Analytics?', 'Sim. Configuramos o botão de WhatsApp, o Google Analytics 4 com eventos de conversão e, se você anuncia, o Meta Pixel.'],
                ]),
            ],
            [
                'slug' => 'loja-virtual-ecommerce',
                'icon' => 'ShoppingCart',
                'group' => 'presence',
                'title' => self::pick($locale, ['pt_BR' => 'Montagem de Loja Virtual', 'es' => 'Creación de tienda virtual', 'en' => 'Online store setup']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Sua loja pronta para vender na plataforma certa', 'es' => 'Tu tienda lista para vender en la plataforma adecuada', 'en' => 'Your store ready to sell on the right platform']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Montamos sua loja virtual na plataforma que faz mais sentido para o seu negócio, como Nuvemshop, Shopify, WooCommerce, Tray ou Loja Integrada, com produtos, pagamentos, frete e domínio configurados.',
                    'es' => 'Montamos tu tienda virtual en la plataforma que tiene más sentido para tu negocio, como Nuvemshop, Shopify o WooCommerce, con productos, pagos, envíos y dominio configurados.',
                    'en' => 'We set up your online store on the platform that best fits your business, such as Shopify, WooCommerce or Nuvemshop, with products, payments, shipping and domain configured.',
                ]),
                'badge' => 'Nuvemshop · Shopify · WooCommerce',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de montar uma loja virtual'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Escolha da plataforma ideal para o seu caso', 'es' => 'Elección de la plataforma ideal para tu caso', 'en' => 'Choosing the right platform for your case']),
                    self::pick($locale, ['pt_BR' => 'Cadastro do catálogo com apoio de IA para importar produtos', 'es' => 'Carga del catálogo con apoyo de IA para importar productos', 'en' => 'Catalog setup with AI-assisted product import']),
                    self::pick($locale, ['pt_BR' => 'Pagamentos, frete e domínio configurados', 'es' => 'Pagos, envíos y dominio configurados', 'en' => 'Payments, shipping and domain configured']),
                    self::pick($locale, ['pt_BR' => 'Integração com WhatsApp, Google Analytics e Meta Pixel', 'es' => 'Integración con WhatsApp, Google Analytics y Meta Pixel', 'en' => 'WhatsApp, Google Analytics and Meta Pixel integration']),
                    self::pick($locale, ['pt_BR' => 'Treinamento para você operar a loja', 'es' => 'Capacitación para que operes la tienda', 'en' => 'Training so you can run the store']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Criação de Loja Virtual em Nuvemshop, Shopify e mais | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Montamos sua loja virtual em Nuvemshop, Shopify, WooCommerce, Tray ou Loja Integrada, com produtos, pagamentos, frete e domínio prontos para vender.'),
                'faq' => self::faq($locale, [
                    ['Qual a melhor plataforma para a minha loja virtual?', 'Depende do tamanho do catálogo, do orçamento mensal, dos meios de pagamento e de quem vai operar a loja. No diagnóstico comparamos as opções e indicamos a que faz mais sentido para o seu caso.'],
                    ['Vocês cadastram os produtos?', 'Sim. Usamos IA para acelerar a importação e a padronização do catálogo a partir de planilhas, fotos ou de outra loja, e revisamos tudo antes de publicar.'],
                    ['Já tenho uma loja. Vocês podem migrar ou melhorar?', 'Sim. Avaliamos a loja atual e propomos melhorias ou a migração para outra plataforma, preservando o catálogo e, sempre que possível, o histórico e o SEO.'],
                    ['Preciso pagar mensalidade da plataforma?', 'A maioria das plataformas cobra um plano mensal ou uma taxa por venda, definidos por elas. O WooCommerce não tem mensalidade de plataforma, mas precisa de hospedagem. Explicamos os custos de cada opção antes de começar.'],
                ]),
            ],
            [
                'slug' => 'automacao-whatsapp',
                'icon' => 'MessageCircle',
                'group' => 'service',
                'title' => self::pick($locale, ['pt_BR' => 'Automação WhatsApp Business', 'es' => 'Automatización de WhatsApp Business', 'en' => 'WhatsApp Business automation']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Atendimento 24 horas sem perder nenhum contato', 'es' => 'Atención 24 horas sin perder ningún contacto', 'en' => '24/7 support without missing a contact']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Atendimento 24/7, qualificação de leads e vendas automatizadas com IA via WhatsApp Business API.',
                    'es' => 'Atención 24/7, calificación de leads y ventas automatizadas con IA vía WhatsApp Business API.',
                    'en' => '24/7 support, lead qualification and AI-powered sales via WhatsApp Business API.',
                ]),
                'badge' => 'WhatsApp API + IA + n8n',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre a Automação WhatsApp Business'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Setup e verificação da Cloud API', 'es' => 'Configuración y verificación de la Cloud API', 'en' => 'Cloud API setup and verification']),
                    self::pick($locale, ['pt_BR' => 'Chatbot com IA conectado ao seu CRM', 'es' => 'Chatbot con IA conectado a tu CRM', 'en' => 'AI chatbot connected to your CRM']),
                    self::pick($locale, ['pt_BR' => 'Funis de qualificação e vendas', 'es' => 'Embudos de calificación y ventas', 'en' => 'Qualification and sales funnels']),
                    self::pick($locale, ['pt_BR' => 'Painel de métricas em tempo real', 'es' => 'Panel de métricas en tiempo real', 'en' => 'Real-time metrics dashboard']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Automação de WhatsApp com IA para Empresas | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Chatbot com IA no WhatsApp Business: atendimento 24 horas, qualificação de leads e vendas automatizadas, conectado ao seu CRM e às suas ferramentas.'),
                'faq' => self::faq($locale, [
                    ['O chatbot substitui o meu atendimento humano?', 'Não. A IA responde às dúvidas frequentes, qualifica o contato e agenda ou vende o que for possível. Quando o caso exige uma pessoa, a conversa é transferida para a equipe com todo o histórico.'],
                    ['Preciso da API oficial do WhatsApp?', 'Para operações profissionais, recomendamos a API oficial da Meta (WhatsApp Business Platform), que é estável e segura. Fazemos a configuração e a verificação da conta.'],
                    ['Funciona com o meu CRM ou sistema?', 'Sim. Integramos com CRMs, planilhas, sistemas de agenda e ERPs via API ou n8n.'],
                ]),
            ],
            [
                'slug' => 'implantacao-chatwoot',
                'icon' => 'Headset',
                'group' => 'service',
                'title' => self::pick($locale, ['pt_BR' => 'Implantação de Chatwoot', 'es' => 'Implementación de Chatwoot', 'en' => 'Chatwoot implementation']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Todos os canais de atendimento em uma só caixa de entrada', 'es' => 'Todos los canales de atención en una sola bandeja de entrada', 'en' => 'All support channels in a single inbox']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Instalamos e configuramos o Chatwoot, plataforma de atendimento de código aberto, para reunir WhatsApp, Instagram, Facebook, e-mail e o chat do site em um só painel, com a sua equipe atendendo junto.',
                    'es' => 'Instalamos y configuramos Chatwoot, plataforma de atención de código abierto, para reunir WhatsApp, Instagram, Facebook, e-mail y el chat del sitio en un solo panel, con tu equipo atendiendo en conjunto.',
                    'en' => 'We install and configure Chatwoot, the open-source customer support platform, to bring WhatsApp, Instagram, Facebook, email and website chat into a single shared inbox.',
                ]),
                'badge' => 'Chatwoot + WhatsApp + IA',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de implantar o Chatwoot na minha empresa'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Instalação em servidor próprio, com HTTPS e backup', 'es' => 'Instalación en servidor propio, con HTTPS y backup', 'en' => 'Self-hosted installation with HTTPS and backups']),
                    self::pick($locale, ['pt_BR' => 'Conexão de WhatsApp, Instagram, Facebook, e-mail e chat do site', 'es' => 'Conexión de WhatsApp, Instagram, Facebook, e-mail y chat del sitio', 'en' => 'WhatsApp, Instagram, Facebook, email and website chat connected']),
                    self::pick($locale, ['pt_BR' => 'Equipes, etiquetas, respostas prontas e distribuição de conversas', 'es' => 'Equipos, etiquetas, respuestas rápidas y distribución de conversaciones', 'en' => 'Teams, labels, canned responses and conversation routing']),
                    self::pick($locale, ['pt_BR' => 'Chatbot com IA e automações com n8n', 'es' => 'Chatbot con IA y automatizaciones con n8n', 'en' => 'AI chatbot and n8n automations']),
                    self::pick($locale, ['pt_BR' => 'Treinamento da equipe de atendimento', 'es' => 'Capacitación del equipo de atención', 'en' => 'Support team training']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Implantação de Chatwoot: Atendimento Multicanal | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Chatwoot instalado em servidor próprio, com WhatsApp, Instagram, e-mail e chat do site em um só painel, chatbot com IA e treinamento da equipe.'),
                'faq' => self::faq($locale, [
                    ['O que é o Chatwoot?', 'É uma plataforma de atendimento ao cliente de código aberto. Ela reúne as conversas de vários canais em uma caixa de entrada compartilhada, com equipes, etiquetas, respostas prontas e relatórios.'],
                    ['Preciso pagar licença por atendente?', 'Na versão de código aberto instalada em servidor próprio, não há licença por atendente: o custo fica com o servidor e, se usar a API oficial do WhatsApp, com as mensagens cobradas pela Meta. Alguns recursos avançados são exclusivos dos planos pagos do Chatwoot.'],
                    ['Dá para conectar o WhatsApp?', 'Sim. O Chatwoot se conecta à API oficial do WhatsApp e, quando faz sentido, a outras integrações. Explicamos as vantagens e os riscos de cada opção.'],
                    ['Vocês cuidam do servidor depois da implantação?', 'Podemos cuidar das atualizações, do backup e do monitoramento, para a sua equipe se preocupar apenas com o atendimento.'],
                ]),
            ],
            [
                'slug' => 'disparos-whatsapp',
                'icon' => 'Send',
                'group' => 'service',
                'title' => self::pick($locale, ['pt_BR' => 'Disparos e Campanhas no WhatsApp', 'es' => 'Envíos y campañas por WhatsApp', 'en' => 'WhatsApp broadcasts and campaigns']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Campanhas para a sua base, com segurança para o seu número', 'es' => 'Campañas para tu base, con seguridad para tu número', 'en' => 'Campaigns to your contacts, keeping your number safe']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Planejamos e configuramos disparos no WhatsApp para clientes que autorizaram o contato: promoções, lembretes, reativação e avisos, com personalização, agendamento e relatórios. Recomendamos a API oficial da Meta e explicamos os riscos de cada alternativa.',
                    'es' => 'Planificamos y configuramos envíos por WhatsApp para clientes que autorizaron el contacto: promociones, recordatorios, reactivación y avisos, con personalización, programación e informes. Recomendamos la API oficial de Meta y explicamos los riesgos de cada alternativa.',
                    'en' => 'We plan and set up WhatsApp broadcasts to customers who opted in: promotions, reminders, win-back and notices, with personalization, scheduling and reports. We recommend the official Meta API and explain the risks of each alternative.',
                ]),
                'badge' => self::pick($locale, ['pt_BR' => 'API oficial + n8n', 'es' => 'API oficial + n8n', 'en' => 'Official API + n8n']),
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de fazer campanhas e disparos no WhatsApp'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Configuração da API oficial e dos modelos de mensagem', 'es' => 'Configuración de la API oficial y de las plantillas de mensaje', 'en' => 'Official API and message template setup']),
                    self::pick($locale, ['pt_BR' => 'Organização da base com consentimento (LGPD)', 'es' => 'Organización de la base con consentimiento', 'en' => 'Opt-in contact base organization']),
                    self::pick($locale, ['pt_BR' => 'Mensagens personalizadas e agendadas', 'es' => 'Mensajes personalizados y programados', 'en' => 'Personalized, scheduled messages']),
                    self::pick($locale, ['pt_BR' => 'Relatórios de entrega, leitura e resposta', 'es' => 'Informes de entrega, lectura y respuesta', 'en' => 'Delivery, read and reply reports']),
                    self::pick($locale, ['pt_BR' => 'Respostas direcionadas para o atendimento (Chatwoot ou CRM)', 'es' => 'Respuestas dirigidas a la atención (Chatwoot o CRM)', 'en' => 'Replies routed to your support team (Chatwoot or CRM)']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Disparo em Massa no WhatsApp com API Oficial | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Campanhas no WhatsApp para a sua base de clientes, com API oficial da Meta, mensagens personalizadas, agendamento, relatórios e respeito à LGPD.'),
                'faq' => self::faq($locale, [
                    ['Disparo em massa no WhatsApp pode bloquear o meu número?', 'Pode, quando é feito por ferramentas não oficiais ou para contatos que não autorizaram. Com a API oficial da Meta, modelos aprovados e uma base com consentimento, o risco cai muito. Avaliamos o seu caso e deixamos claros os riscos de cada opção.'],
                    ['Quanto custa enviar mensagens pela API oficial?', 'A Meta cobra pelas mensagens de modelo enviadas, com valores que variam conforme a categoria (marketing, utilidade ou autenticação) e o país. Mostramos a estimativa antes de cada campanha.'],
                    ['Posso enviar para qualquer lista de contatos?', 'Não é recomendado. Pela LGPD e pelas regras do WhatsApp, o ideal é enviar apenas para quem autorizou receber mensagens da sua empresa. Ajudamos a organizar a base e a coletar esse consentimento.'],
                ]),
            ],
            [
                'slug' => 'automacao-instagram',
                'icon' => 'Instagram',
                'group' => 'service',
                'title' => self::pick($locale, ['pt_BR' => 'Automação Instagram', 'es' => 'Automatización de Instagram', 'en' => 'Instagram automation']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Nenhum comentário ou direct sem resposta', 'es' => 'Ningún comentario o mensaje directo sin respuesta', 'en' => 'No comment or DM left unanswered']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Captura de leads, respostas inteligentes em comentários e DMs, engajamento e venda direto pelo Instagram.',
                    'es' => 'Captura de leads, respuestas inteligentes en comentarios y DMs, engagement y venta directo por Instagram.',
                    'en' => 'Lead capture, smart replies on comments and DMs, engagement and selling on Instagram.',
                ]),
                'badge' => 'Instagram API + IA',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre a Automação Instagram'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Auto-resposta em comentários e DMs', 'es' => 'Respuesta automática en comentarios y DMs', 'en' => 'Auto-reply for comments and DMs']),
                    self::pick($locale, ['pt_BR' => 'Captura e envio de leads para CRM', 'es' => 'Captura y envío de leads al CRM', 'en' => 'Capture and send leads to CRM']),
                    self::pick($locale, ['pt_BR' => 'Sequências de nutrição automática', 'es' => 'Secuencias de nutrición automática', 'en' => 'Automatic nurture sequences']),
                    self::pick($locale, ['pt_BR' => 'Relatórios de engajamento por post', 'es' => 'Informes de engagement por post', 'en' => 'Per-post engagement reports']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Automação de Instagram: Comentários e Directs com IA | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Respostas automáticas com IA em comentários e directs, captura de leads e envio para o seu CRM. Transforme o engajamento do Instagram em vendas.'),
                'faq' => self::faq($locale, [
                    ['A automação de Instagram é permitida?', 'Sim, quando feita pela API oficial da Meta, que permite responder comentários e mensagens diretas de contas profissionais.'],
                    ['Funciona com posts e anúncios?', 'Sim. Podemos acionar respostas a partir de palavras-chave em comentários de posts e anúncios e levar a conversa para o direct ou para o WhatsApp.'],
                ]),
            ],
            [
                'slug' => 'automacao-n8n',
                'icon' => 'Network',
                'group' => 'automation',
                'title' => self::pick($locale, ['pt_BR' => 'Automação com n8n', 'es' => 'Automatización con n8n', 'en' => 'n8n automation']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Seus sistemas trabalhando juntos, sem digitação dupla', 'es' => 'Tus sistemas trabajando juntos, sin doble digitación', 'en' => 'Your systems working together, no double entry']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Implantamos o n8n em servidor próprio e criamos fluxos que conectam CRM, planilhas, ERP, WhatsApp, e-mail e agentes de IA, com monitoramento de falhas e documentação.',
                    'es' => 'Implementamos n8n en servidor propio y creamos flujos que conectan CRM, planillas, ERP, WhatsApp, e-mail y agentes de IA, con monitoreo de fallas y documentación.',
                    'en' => 'We deploy self-hosted n8n and build workflows connecting CRM, spreadsheets, ERP, WhatsApp, email and AI agents, with failure monitoring and documentation.',
                ]),
                'badge' => 'n8n + APIs + IA',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de criar automações com n8n'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Instalação do n8n em servidor próprio, com HTTPS e backup', 'es' => 'Instalación de n8n en servidor propio, con HTTPS y backup', 'en' => 'Self-hosted n8n installation with HTTPS and backups']),
                    self::pick($locale, ['pt_BR' => 'Fluxos entre CRM, planilhas, ERP, WhatsApp e e-mail', 'es' => 'Flujos entre CRM, planillas, ERP, WhatsApp y e-mail', 'en' => 'Workflows across CRM, spreadsheets, ERP, WhatsApp and email']),
                    self::pick($locale, ['pt_BR' => 'Agentes de IA dentro dos fluxos', 'es' => 'Agentes de IA dentro de los flujos', 'en' => 'AI agents inside your workflows']),
                    self::pick($locale, ['pt_BR' => 'Alertas de falha e monitoramento', 'es' => 'Alertas de fallas y monitoreo', 'en' => 'Failure alerts and monitoring']),
                    self::pick($locale, ['pt_BR' => 'Documentação e treinamento para a sua equipe', 'es' => 'Documentación y capacitación para tu equipo', 'en' => 'Documentation and training for your team']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Especialista em n8n: Implantação e Automações | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Implantação de n8n em servidor próprio e criação de automações entre CRM, ERP, planilhas, WhatsApp e IA, com monitoramento, documentação e treinamento.'),
                'faq' => self::faq($locale, [
                    ['O que é o n8n?', 'É uma ferramenta de automação de fluxos de trabalho que conecta centenas de aplicativos e APIs. Ela pode rodar em servidor próprio, o que dá mais controle sobre os dados e os custos.'],
                    ['n8n em servidor próprio ou na nuvem do n8n?', 'Em servidor próprio você tem mais controle e custo previsível; na nuvem oficial, menos manutenção. Indicamos a melhor opção para o volume e a sensibilidade dos seus dados.'],
                    ['Vocês ensinam a minha equipe a criar automações?', 'Sim. Entregamos documentação e treinamento, e também oferecemos mentoria para quem quer aprender a criar os próprios fluxos.'],
                ]),
            ],
            [
                'slug' => 'automacao-processos',
                'icon' => 'Workflow',
                'group' => 'automation',
                'title' => self::pick($locale, ['pt_BR' => 'Automação de Processos Internos', 'es' => 'Automatización de procesos internos', 'en' => 'Internal process automation']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Menos tarefa manual, mais tempo para o que importa', 'es' => 'Menos tareas manuales, más tiempo para lo que importa', 'en' => 'Less manual work, more time for what matters']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Aprovações automáticas, integrações entre sistemas e relatórios em tempo real para times mais produtivos.',
                    'es' => 'Aprobaciones automáticas, integraciones entre sistemas e informes en tiempo real para equipos más productivos.',
                    'en' => 'Automated approvals, system integrations and real-time reports for more productive teams.',
                ]),
                'badge' => 'n8n + APIs + IA',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre Automação de Processos Internos'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Mapeamento de processos com IA', 'es' => 'Mapeo de procesos con IA', 'en' => 'AI-driven process mapping']),
                    self::pick($locale, ['pt_BR' => 'Workflows n8n customizados', 'es' => 'Workflows n8n personalizados', 'en' => 'Custom n8n workflows']),
                    self::pick($locale, ['pt_BR' => 'Integração com seus sistemas via API', 'es' => 'Integración con tus sistemas vía API', 'en' => 'Integration with your systems via API']),
                    self::pick($locale, ['pt_BR' => 'Dashboards de acompanhamento', 'es' => 'Dashboards de seguimiento', 'en' => 'Tracking dashboards']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Automação de Processos Empresariais com IA | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Aprovações, relatórios e integrações automáticas com n8n, APIs e IA. Mapeamos seus processos e eliminamos o trabalho manual repetitivo da sua equipe.'),
                'faq' => [],
            ],
            [
                'slug' => 'integracao-sistemas',
                'icon' => 'Database',
                'group' => 'automation',
                'title' => self::pick($locale, ['pt_BR' => 'Integração de Sistemas Legados', 'es' => 'Integración de sistemas legados', 'en' => 'Legacy systems integration']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Integração sem parar a sua operação', 'es' => 'Integración sin detener tu operación', 'en' => 'Integration without stopping your operation']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Conectamos sistemas antigos com novas tecnologias sem interromper operações, com segurança e auditoria.',
                    'es' => 'Conectamos sistemas antiguos con nuevas tecnologías sin interrumpir operaciones, con seguridad y auditoría.',
                    'en' => 'We connect legacy systems with new technologies without interrupting operations, with security and audit.',
                ]),
                'badge' => 'Laravel + APIs REST',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre Integração de Sistemas'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Discovery e arquitetura de integração', 'es' => 'Discovery y arquitectura de integración', 'en' => 'Integration discovery and architecture']),
                    self::pick($locale, ['pt_BR' => 'API gateway e autenticação centralizada', 'es' => 'API gateway y autenticación centralizada', 'en' => 'API gateway and centralized auth']),
                    self::pick($locale, ['pt_BR' => 'Pipelines ETL e sincronização', 'es' => 'Pipelines ETL y sincronización', 'en' => 'ETL pipelines and sync']),
                    self::pick($locale, ['pt_BR' => 'Monitoramento e observabilidade', 'es' => 'Monitoreo y observabilidad', 'en' => 'Monitoring and observability']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Integração de Sistemas Legados e APIs | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Conectamos sistemas antigos a novas ferramentas por API, sem parar a operação: sincronização de dados, autenticação centralizada e monitoramento.'),
                'faq' => [],
            ],
            [
                'slug' => 'sistemas-sob-medida',
                'icon' => 'Globe',
                'group' => 'systems',
                'title' => self::pick($locale, ['pt_BR' => 'Sistemas Web Sob Medida', 'es' => 'Sistemas web a medida', 'en' => 'Custom web systems']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Mais de 30 projetos entregues', 'es' => 'Más de 30 proyectos entregados', 'en' => '30+ projects delivered']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Plataformas customizadas, ERPs, dashboards executivos e portais de cliente completos, rápidos e escaláveis. Também resgatamos sistemas deixados pela metade.',
                    'es' => 'Plataformas personalizadas, ERPs, dashboards ejecutivos y portales de cliente completos, rápidos y escalables. También rescatamos sistemas abandonados a mitad de camino.',
                    'en' => 'Custom platforms, ERPs, executive dashboards and complete client portals, fast and scalable. We also rescue unfinished systems.',
                ]),
                'badge' => 'Laravel + Inertia + Vue',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre Sistemas Web Sob Medida'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Discovery de produto e UX', 'es' => 'Discovery de producto y UX', 'en' => 'Product discovery and UX']),
                    self::pick($locale, ['pt_BR' => 'Desenvolvimento ágil em sprints', 'es' => 'Desarrollo ágil en sprints', 'en' => 'Agile development in sprints']),
                    self::pick($locale, ['pt_BR' => 'Deploy automatizado e CI/CD', 'es' => 'Deploy automatizado y CI/CD', 'en' => 'Automated deploy and CI/CD']),
                    self::pick($locale, ['pt_BR' => 'Suporte e evolução contínua', 'es' => 'Soporte y evolución continua', 'en' => 'Ongoing support and evolution']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'Desenvolvimento de Sistemas Web Sob Medida | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Sistemas web, ERPs e portais sob medida em Laravel, feitos para o seu processo. Também resgatamos e modernizamos sistemas abandonados. Mais de 30 projetos.'),
                'faq' => self::faq($locale, [
                    ['Vocês assumem um sistema que outro desenvolvedor deixou pela metade?', 'Sim. Avaliamos o código e os dados e decidimos com você entre modernizar o que existe ou reconstruir aproveitando o banco de dados, sem perder o histórico.'],
                    ['Quanto custa um sistema sob medida?', 'Depende do escopo. Por isso começamos com um diagnóstico gratuito e entregamos uma proposta com escopo, prazo e investimento. O sistema também pode ser construído em etapas.'],
                ]),
            ],
            [
                'slug' => 'ia-analise-preditiva',
                'icon' => 'Brain',
                'group' => 'systems',
                'title' => self::pick($locale, ['pt_BR' => 'IA para Análise Preditiva', 'es' => 'IA para análisis predictivo', 'en' => 'AI for predictive analytics']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Decisões guiadas pelos seus dados', 'es' => 'Decisiones guiadas por tus datos', 'en' => 'Decisions driven by your data']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Insights automáticos, previsões e decisões baseadas em dados com modelos de IA e LLMs.',
                    'es' => 'Insights automáticos, pronósticos y decisiones basadas en datos con modelos de IA y LLMs.',
                    'en' => 'Automated insights, forecasts and data-driven decisions with AI models and LLMs.',
                ]),
                'badge' => 'OpenAI / Claude / Gemini',
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre IA para Análise Preditiva'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Coleta e limpeza de dados', 'es' => 'Recolección y limpieza de datos', 'en' => 'Data collection and cleaning']),
                    self::pick($locale, ['pt_BR' => 'Modelos preditivos customizados', 'es' => 'Modelos predictivos personalizados', 'en' => 'Custom predictive models']),
                    self::pick($locale, ['pt_BR' => 'Dashboards interativos', 'es' => 'Dashboards interactivos', 'en' => 'Interactive dashboards']),
                    self::pick($locale, ['pt_BR' => 'Alertas e recomendações via IA', 'es' => 'Alertas y recomendaciones vía IA', 'en' => 'AI-powered alerts and recommendations']),
                ],
                'process' => self::defaultProcess($locale),
                'seoTitle' => self::ptOnly($locale, 'IA para Análise de Dados e Previsões | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Modelos de IA e LLMs aplicados aos dados da sua empresa: previsões, alertas, recomendações e dashboards para decidir com mais segurança.'),
                'faq' => [],
            ],
            [
                'slug' => 'mentoria-automacao-e-tecnologia',
                'icon' => 'GraduationCap',
                'group' => 'mentoring',
                'title' => self::pick($locale, ['pt_BR' => 'Mentoria em Automação, IA e Tecnologia', 'es' => 'Mentoría en automatización, IA y tecnología', 'en' => 'Automation, AI and technology mentoring']),
                'highlight' => self::pick($locale, ['pt_BR' => 'Aprenda a automatizar e decida a tecnologia com segurança', 'es' => 'Aprende a automatizar y decide la tecnología con seguridad', 'en' => 'Learn to automate and make tech decisions with confidence']),
                'description' => self::pick($locale, [
                    'pt_BR' => 'Mentoria individual para empreendedores e profissionais que querem aprender n8n e agentes de IA na prática, e para empresários que precisam decidir o que digitalizar, quais ferramentas usar e como contratar tecnologia.',
                    'es' => 'Mentoría individual para emprendedores y profesionales que quieren aprender n8n y agentes de IA en la práctica, y para empresarios que necesitan decidir qué digitalizar, qué herramientas usar y cómo contratar tecnología.',
                    'en' => 'One-on-one mentoring for entrepreneurs and professionals who want to learn n8n and AI agents hands-on, and for business owners deciding what to digitize, which tools to use and how to hire technology.',
                ]),
                'badge' => self::pick($locale, ['pt_BR' => 'n8n + IA + Gestão', 'es' => 'n8n + IA + Gestión', 'en' => 'n8n + AI + Management']),
                'whatsapp' => $whatsappBase.rawurlencode('Olá, gostaria de saber mais sobre a mentoria em automação e IA'),
                'deliverables' => [
                    self::pick($locale, ['pt_BR' => 'Encontros individuais online, ao vivo', 'es' => 'Encuentros individuales online, en vivo', 'en' => 'Live one-on-one online sessions']),
                    self::pick($locale, ['pt_BR' => 'Plano de automação e tecnologia para o seu negócio', 'es' => 'Plan de automatización y tecnología para tu negocio', 'en' => 'Automation and technology plan for your business']),
                    self::pick($locale, ['pt_BR' => 'Prática com n8n e agentes de IA nos seus casos reais', 'es' => 'Práctica con n8n y agentes de IA en tus casos reales', 'en' => 'Hands-on n8n and AI agents on your real cases']),
                    self::pick($locale, ['pt_BR' => 'Apoio na escolha de ferramentas, fornecedores e prioridades', 'es' => 'Apoyo en la elección de herramientas, proveedores y prioridades', 'en' => 'Help choosing tools, vendors and priorities']),
                    self::pick($locale, ['pt_BR' => 'Formato e frequência combinados com você', 'es' => 'Formato y frecuencia acordados contigo', 'en' => 'Format and frequency agreed with you']),
                ],
                'process' => [
                    ['title' => self::pick($locale, ['pt_BR' => 'Conversa inicial', 'es' => 'Conversación inicial', 'en' => 'Intro call']), 'description' => self::pick($locale, ['pt_BR' => 'Entendemos o seu momento, os seus objetivos e o que você quer aprender ou decidir.', 'es' => 'Entendemos tu momento, tus objetivos y lo que quieres aprender o decidir.', 'en' => 'We understand where you are, your goals and what you want to learn or decide.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Plano personalizado', 'es' => 'Plan personalizado', 'en' => 'Personalized plan']), 'description' => self::pick($locale, ['pt_BR' => 'Montamos um roteiro de encontros com os temas e as entregas de cada etapa.', 'es' => 'Armamos una hoja de ruta con los temas y entregas de cada etapa.', 'en' => 'We build a session roadmap with the topics and outcomes of each stage.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Encontros práticos', 'es' => 'Encuentros prácticos', 'en' => 'Hands-on sessions']), 'description' => self::pick($locale, ['pt_BR' => 'Trabalhamos nos seus casos reais, com exercícios e revisão do que você construiu.', 'es' => 'Trabajamos en tus casos reales, con ejercicios y revisión de lo que construiste.', 'en' => 'We work on your real cases, with exercises and reviews of what you built.'])],
                    ['title' => self::pick($locale, ['pt_BR' => 'Autonomia', 'es' => 'Autonomía', 'en' => 'Autonomy']), 'description' => self::pick($locale, ['pt_BR' => 'Você sai com o conhecimento e o plano para seguir sozinho, com a opção de continuar o acompanhamento.', 'es' => 'Sales con el conocimiento y el plan para seguir solo, con la opción de continuar el acompañamiento.', 'en' => 'You leave with the knowledge and plan to move forward, with the option to keep the support going.'])],
                ],
                'seoTitle' => self::ptOnly($locale, 'Mentoria em n8n, IA e Automação para Empresas | WMST'),
                'seoDescription' => self::ptOnly($locale, 'Mentoria individual em n8n, agentes de IA e automação, e consultoria de tecnologia para empresários decidirem o que digitalizar e como investir.'),
                'faq' => self::faq($locale, [
                    ['Preciso saber programar para fazer a mentoria?', 'Não. O n8n é uma ferramenta visual, e o conteúdo é adaptado ao seu nível. Para quem já programa, aprofundamos em APIs e integrações.'],
                    ['Para quem é a mentoria?', 'Para empreendedores que querem automatizar o próprio negócio, profissionais que querem aprender a criar automações e empresários que precisam de apoio para tomar decisões de tecnologia.'],
                    ['Como funcionam os encontros?', 'Os encontros são online e ao vivo. Formato, duração e frequência são combinados no início, conforme o seu objetivo.'],
                ]),
            ],
        ];
    }

    /**
     * Texto exclusivo da versão em português (SEO local); nos demais idiomas a página usa título e descrição.
     */
    private static function ptOnly(string $locale, string $text): ?string
    {
        return $locale === 'pt_BR' ? $text : null;
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $items
     * @return array<int, array{question: string, answer: string}>
     */
    private static function faq(string $locale, array $items): array
    {
        if ($locale !== 'pt_BR') {
            return [];
        }

        return array_map(fn (array $item): array => ['question' => $item[0], 'answer' => $item[1]], $items);
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    public static function findProduct(string $slug, string $locale = 'pt_BR'): ?array
    {
        foreach (self::products($locale) as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findService(string $slug, string $locale = 'pt_BR'): ?array
    {
        foreach (self::services($locale) as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private static function defaultProcess(string $locale): array
    {
        return [
            ['title' => self::pick($locale, ['pt_BR' => 'Diagnóstico', 'es' => 'Diagnóstico', 'en' => 'Discovery']), 'description' => self::pick($locale, ['pt_BR' => 'Mapeamos seus processos atuais e oportunidades de automação.', 'es' => 'Mapeamos tus procesos actuales y oportunidades de automatización.', 'en' => 'We map your current processes and automation opportunities.'])],
            ['title' => self::pick($locale, ['pt_BR' => 'Proposta', 'es' => 'Propuesta', 'en' => 'Proposal']), 'description' => self::pick($locale, ['pt_BR' => 'Escopo, cronograma e retorno esperado em até 48h.', 'es' => 'Alcance, cronograma y retorno esperado en hasta 48h.', 'en' => 'Scope, timeline and expected ROI within 48h.'])],
            ['title' => self::pick($locale, ['pt_BR' => 'Implementação', 'es' => 'Implementación', 'en' => 'Implementation']), 'description' => self::pick($locale, ['pt_BR' => 'Sprints semanais com entregas contínuas e validação.', 'es' => 'Sprints semanales con entregas continuas y validación.', 'en' => 'Weekly sprints with continuous delivery and validation.'])],
            ['title' => self::pick($locale, ['pt_BR' => 'Operação', 'es' => 'Operación', 'en' => 'Operation']), 'description' => self::pick($locale, ['pt_BR' => 'Suporte, monitoramento e melhorias contínuas pós go-live.', 'es' => 'Soporte, monitoreo y mejoras continuas post go-live.', 'en' => 'Support, monitoring and continuous improvement after go-live.'])],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function cases(string $locale = 'pt_BR'): array
    {
        return [
            [
                'slug' => 'zcops-seguranca-privada-eventos',
                'icon' => 'ShieldCheck',
                'metric' => '+10 mil',
                'segment' => self::pick($locale, ['pt_BR' => 'Eventos geridos · Segurança privada', 'es' => 'Eventos gestionados · Seguridad privada', 'en' => 'Events managed · Private security']),
                'title' => self::pick($locale, [
                    'pt_BR' => 'ZCOPS: do orçamento à fatura, com ponto por QR code no evento',
                    'es' => 'ZCOPS: del presupuesto a la factura, con control de asistencia por código QR',
                    'en' => 'ZCOPS: from quote to invoice, with QR code check-in at every event',
                ]),
                'challenge' => self::pick($locale, [
                    'pt_BR' => 'Empresa de segurança privada de São Paulo com um sistema começado por outro desenvolvedor e deixado pela metade, mas com anos de histórico de eventos e vigilantes que não podiam se perder.',
                    'es' => 'Empresa de seguridad privada de São Paulo con un sistema iniciado por otro desarrollador y abandonado a mitad de camino, pero con años de historial de eventos y vigilantes que no podían perderse.',
                    'en' => 'A São Paulo private security company with a system started by another developer and left unfinished, holding years of event and guard history that could not be lost.',
                ]),
                'solution' => self::pick($locale, [
                    'pt_BR' => 'Reconstruímos o sistema do zero em Laravel sobre o banco existente, sem perder os dados e sem exigir nova senha dos usuários. Hoje ele leva cada evento do orçamento à fatura, monta a escala dos vigilantes com checagem de conflito de horário e registra a presença por crachá com QR code lido pela câmera.',
                    'es' => 'Reconstruimos el sistema desde cero en Laravel sobre la base existente, sin perder datos ni pedir nuevas contraseñas. Hoy lleva cada evento del presupuesto a la factura, arma la escala de vigilantes con control de conflictos de horario y registra la asistencia con credencial QR leída por la cámara.',
                    'en' => 'We rebuilt the system from scratch in Laravel on top of the existing database, keeping all data and every user password. It now takes each event from quote to invoice, schedules guards with time-conflict checks and records attendance through QR badges scanned by camera.',
                ]),
                'result' => self::pick($locale, [
                    'pt_BR' => 'Mais de 10 mil eventos e 135 mil escalas de colaboradores no sistema, com propostas, contratos e listas de pagamento gerados em PDF e Excel. Em evolução contínua desde 2025.',
                    'es' => 'Más de 10 mil eventos y 135 mil asignaciones de colaboradores en el sistema, con propuestas, contratos y listas de pago en PDF y Excel. En evolución continua desde 2025.',
                    'en' => 'Over 10,000 events and 135,000 staff assignments in the system, with proposals, contracts and payroll lists exported to PDF and Excel. Continuously evolving since 2025.',
                ]),
                'tags' => ['Laravel', 'Livewire', 'QR code', 'São Paulo'],
                'link' => 'https://zcops.com.br',
            ],
            [
                'slug' => 'wbco-erp-fiscal-financeiro',
                'icon' => 'FileText',
                'metric' => '5 bancos',
                'segment' => self::pick($locale, ['pt_BR' => 'Integrados · Contabilidade', 'es' => 'Integrados · Contabilidad', 'en' => 'Integrated · Accounting']),
                'title' => self::pick($locale, [
                    'pt_BR' => 'WBCO: ERP fiscal e financeiro para um escritório de inteligência tributária',
                    'es' => 'WBCO: ERP fiscal y financiero para una consultoría tributaria',
                    'en' => 'WBCO: fiscal and financial ERP for a tax consultancy',
                ]),
                'challenge' => self::pick($locale, [
                    'pt_BR' => 'Escritório de contabilidade e consultoria tributária de São Paulo que precisava reunir em um só lugar a conferência de notas, o financeiro e a cobrança, antes espalhados em ferramentas diferentes.',
                    'es' => 'Oficina de contabilidad y consultoría tributaria de São Paulo que necesitaba reunir en un solo lugar la revisión de facturas, las finanzas y la cobranza.',
                    'en' => 'A São Paulo accounting and tax consultancy that needed invoice auditing, finance and billing in a single place.',
                ]),
                'solution' => self::pick($locale, [
                    'pt_BR' => 'Desenvolvemos o Scopo Fiscal: importação de XML de NF-e (inclusive em lote), apuração por NCM e CFOP, emissão de NFS-e, contas a pagar e a receber com boletos, remessa bancária e PIX, leitura automática de extratos e integração com o Bling.',
                    'es' => 'Desarrollamos Scopo Fiscal: importación de XML de NF-e (también en lote), análisis por NCM y CFOP, emisión de NFS-e, cuentas por pagar y cobrar con boletos, remesas bancarias y PIX, lectura automática de extractos e integración con Bling.',
                    'en' => 'We built Scopo Fiscal: NF-e XML import (including bulk), NCM/CFOP analysis, NFS-e issuing, payables and receivables with bank slips, bank remittance and PIX, automatic bank statement reading and Bling integration.',
                ]),
                'result' => self::pick($locale, [
                    'pt_BR' => 'Extratos de 5 bancos lidos automaticamente, cobrança centralizada e mais de 240 entregas entre 2023 e 2025, incluindo a modernização completa da plataforma sem parar a rotina do escritório.',
                    'es' => 'Extractos de 5 bancos leídos automáticamente, cobranza centralizada y más de 240 entregas entre 2023 y 2025, incluida la modernización completa de la plataforma sin detener la operación.',
                    'en' => 'Statements from 5 banks read automatically, centralized billing and 240+ releases between 2023 and 2025, including a full platform modernization without stopping daily operations.',
                ]),
                'tags' => ['ERP', 'NF-e', 'NFS-e', 'São Paulo'],
                'link' => 'https://wbco.com.br',
            ],
            [
                'slug' => 'erp-entidade-de-classe-nacional',
                'icon' => 'Landmark',
                'metric' => '+10 mil',
                'segment' => self::pick($locale, ['pt_BR' => 'Títulos emitidos · Entidade de classe', 'es' => 'Títulos emitidos · Entidad gremial', 'en' => 'Invoices issued · Trade association']),
                'title' => self::pick($locale, [
                    'pt_BR' => 'ERP completo para uma entidade de classe nacional',
                    'es' => 'ERP completo para una entidad gremial nacional',
                    'en' => 'Complete ERP for a national trade association',
                ]),
                'challenge' => self::pick($locale, [
                    'pt_BR' => 'Entidade com cerca de 200 empresas associadas, em São Paulo, que dependia de um sistema herdado e acoplado a módulos de terceiros para cobrar associados, pagar fornecedores e fechar a contabilidade.',
                    'es' => 'Entidad con cerca de 200 empresas asociadas, en São Paulo, que dependía de un sistema heredado y acoplado a módulos de terceros para cobrar, pagar y cerrar la contabilidad.',
                    'en' => 'An association with about 200 member companies in São Paulo relying on a legacy system tied to third-party modules to bill members, pay suppliers and close the books.',
                ]),
                'solution' => self::pick($locale, [
                    'pt_BR' => 'Assumimos e modernizamos o sistema, aproveitando os dados e as regras existentes: faturamento em lote, boletos de quatro bancos enviados por e-mail automaticamente, folha de pagamento, orçamento e exportação contábil pronta para o Sage, com perfis de acesso e auditoria. O ERP troca dados com o sistema de rastreabilidade de uma organização parceira, também desenvolvido pela WMST, sem digitação dupla.',
                    'es' => 'Asumimos y modernizamos el sistema aprovechando datos y reglas existentes: facturación en lote, boletos de cuatro bancos enviados por e-mail automáticamente, nómina, presupuesto y exportación contable lista para Sage, con perfiles de acceso y auditoría. El ERP intercambia datos con el sistema de trazabilidad de una organización socia, también desarrollado por WMST, sin doble digitación.',
                    'en' => 'We took over and modernized the system, reusing existing data and rules: batch billing, bank slips from four banks emailed automatically, payroll, budgeting and accounting export ready for Sage, with access roles and audit logs. The ERP exchanges data with a partner organization’s traceability system, also built by WMST, with no double entry.',
                ]),
                'result' => self::pick($locale, [
                    'pt_BR' => 'Mais de 10 mil títulos emitidos e 50 mil lançamentos contábeis gerados pelo sistema, com cada acesso controlado por perfil e auditado.',
                    'es' => 'Más de 10 mil títulos emitidos y 50 mil asientos contables generados por el sistema, con cada acceso controlado y auditado.',
                    'en' => 'Over 10,000 invoices issued and 50,000 accounting entries generated, with every access role-controlled and audited.',
                ]),
                'tags' => ['ERP', 'Financeiro', 'Contabilidade', 'São Paulo'],
                'link' => null,
            ],
            [
                'slug' => 'rastreabilidade-distribuicao-agronegocio',
                'icon' => 'Map',
                'metric' => '32 UFs',
                'segment' => self::pick($locale, ['pt_BR' => 'Com distribuição rastreada · Agronegócio', 'es' => 'Con distribución rastreada · Agronegocio', 'en' => 'With tracked distribution · Agribusiness']),
                'title' => self::pick($locale, [
                    'pt_BR' => 'Rastreabilidade da distribuição nacional para uma entidade do agronegócio',
                    'es' => 'Trazabilidad de la distribución nacional para una entidad del agronegocio',
                    'en' => 'Nationwide distribution traceability for an agribusiness entity',
                ]),
                'challenge' => self::pick($locale, [
                    'pt_BR' => 'O controle de lotes, selos e distribuição estava preso a um sistema genérico, sem perfis de acesso adequados e com digitação manual das notas enviadas pelo operador logístico.',
                    'es' => 'El control de lotes, sellos y distribución estaba atado a un sistema genérico, sin perfiles de acceso adecuados y con carga manual de las notas del operador logístico.',
                    'en' => 'Batch, seal and distribution control was locked in a generic system, without proper access roles and with manual entry of the logistics operator’s invoices.',
                ]),
                'solution' => self::pick($locale, [
                    'pt_BR' => 'Transformamos esse módulo em uma plataforma dedicada e multiempresa: as notas chegam automaticamente do sistema do operador logístico via API, cada alteração fica registrada e a fiscalização oficial tem um painel próprio, limitado aos seus estados. A plataforma se integra ao ERP da organização parceira, que usa os mesmos dados na gestão e na cobrança.',
                    'es' => 'Convertimos ese módulo en una plataforma dedicada y multiempresa: las notas llegan automáticamente del sistema del operador logístico vía API, cada cambio queda registrado y la fiscalización oficial tiene su propio panel. La plataforma se integra al ERP de la organización socia, que usa los mismos datos en la gestión y la cobranza.',
                    'en' => 'We turned that module into a dedicated multi-company platform: invoices arrive automatically from the logistics operator via API, every change is logged and official inspectors get their own state-scoped dashboard. The platform is integrated with the partner organization’s ERP, which uses the same data for management and billing.',
                ]),
                'result' => self::pick($locale, [
                    'pt_BR' => 'Mais de 13 mil registros de distribuição por ano acompanhados em 32 estados, com relatórios oficiais em PDF gerados com um clique.',
                    'es' => 'Más de 13 mil registros de distribución por año seguidos en 32 estados, con informes oficiales en PDF generados con un clic.',
                    'en' => 'Over 13,000 distribution records a year tracked across 32 states, with official PDF reports generated in one click.',
                ]),
                'tags' => ['API', 'Rastreabilidade', 'Multiempresa', 'São Paulo'],
                'link' => null,
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function testimonials(string $locale = 'pt_BR'): array
    {
        return [
            [
                'name' => 'Carlos Silva',
                'role' => self::pick($locale, ['pt_BR' => 'CEO', 'es' => 'CEO', 'en' => 'CEO']),
                'company' => 'TechStart Solucoes',
                'testimonial' => self::pick($locale, [
                    'pt_BR' => 'A automação de WhatsApp da WMST revolucionou nosso atendimento. Vendemos 24/7 sem precisar de equipe gigante. Recuperamos o investimento em 2 meses!',
                    'es' => 'La automatizacion de WhatsApp de WMST revoluciono nuestra atencion. Vendemos 24/7 sin equipo gigante. Recuperamos la inversion en 2 meses!',
                    'en' => "WMST's WhatsApp automation transformed our support. We sell 24/7 without a huge team. We got our investment back in 2 months!",
                ]),
            ],
            [
                'name' => 'Dra. Ana Santos',
                'role' => self::pick($locale, ['pt_BR' => 'Diretora', 'es' => 'Directora', 'en' => 'Director']),
                'company' => 'Clinica Vida & saúde',
                'testimonial' => self::pick($locale, [
                    'pt_BR' => 'O Agenda Clinic eliminou nossa fila de espera. A IA agenda tudo automaticamente e os pacientes adoram a praticidade.',
                    'es' => 'Agenda Clinic elimino nuestra fila de espera. La IA agenda todo y los pacientes aman la practicidad.',
                    'en' => 'Agenda Clinic eliminated our waiting list. The AI books everything automatically and patients love the convenience.',
                ]),
            ],
            [
                'name' => 'Roberto Lima',
                'role' => self::pick($locale, ['pt_BR' => 'Proprietario', 'es' => 'Propietario', 'en' => 'Owner']),
                'company' => 'Delivery Express',
                'testimonial' => self::pick($locale, [
                    'pt_BR' => 'O IBOX Delivery nos colocou no mesmo nivel dos grandes players. Sistema robusto, suporte excepcional e resultados desde o primeiro dia.',
                    'es' => 'IBOX Delivery nos puso al nivel de los grandes. Sistema robusto, soporte excepcional y resultados desde el primer dia.',
                    'en' => 'IBOX Delivery put us on par with the major players. Robust system, exceptional support and results from day one.',
                ]),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function company(string $locale = 'pt_BR'): array
    {
        return [
            'mission' => self::pick($locale, [
                'pt_BR' => 'Transformar empresas em máquinas de crescimento através de software sob medida e automações inteligentes com IA.',
                'es' => 'Transformar empresas en maquinas de crecimiento mediante software a medida y automatizaciones inteligentes con IA.',
                'en' => 'Turn companies into growth machines through custom software and AI-powered intelligent automation.',
            ]),
            'vision' => self::pick($locale, [
                'pt_BR' => 'Ser referência em automação e IA aplicada para PMEs no Brasil e América Latina.',
                'es' => 'Ser referente en automatizacion e IA aplicada para PYMEs en Brasil y America Latina.',
                'en' => 'Be the reference in applied automation and AI for SMBs in Brazil and Latin America.',
            ]),
            'story' => self::pick($locale, [
                'pt_BR' => 'Fundada em Lorena, a WMST nasceu da união entre engenharia de software e obsessão por resultados de negócio. Já entregamos mais de 30 projetos para clínicas, restaurantes, e-commerces, indústrias e prestadores de serviço que precisam crescer sem ampliar equipe.',
                'es' => 'Fundada en Lorena, WMST nacio de la union entre ingenieria de software y obsesion por resultados de negócio. Ya entregamos mas de 30 proyectos para clinicas, restaurantes, e-commerces, industrias y prestadores de servicios que necesitan crecer sin ampliar equipo.',
                'en' => 'Founded in Lorena, WMST was born from the union of software engineering and a relentless focus on business results. We have delivered over 30 projects for clinics, restaurants, e-commerce, manufacturers and service providers that need to grow without scaling headcount.',
            ]),
            'values' => [
                [
                    'icon' => 'Zap',
                    'title' => self::pick($locale, ['pt_BR' => 'Velocidade com qualidade', 'es' => 'Velocidad con calidad', 'en' => 'Speed with quality']),
                    'description' => self::pick($locale, ['pt_BR' => 'Entregas contínuas em sprints curtos com testes automatizados.', 'es' => 'Entregas continuas en sprints cortos con tests automatizados.', 'en' => 'Continuous delivery in short sprints with automated testing.']),
                ],
                [
                    'icon' => 'ShieldCheck',
                    'title' => self::pick($locale, ['pt_BR' => 'Segurança em primeiro lugar', 'es' => 'Seguridad primero', 'en' => 'Security first']),
                    'description' => self::pick($locale, ['pt_BR' => 'Boas práticas OWASP, criptografia e LGPD em cada projeto.', 'es' => 'Buenas practicas OWASP, cifrado y GDPR/LGPD en cada proyecto.', 'en' => 'OWASP best practices, encryption and GDPR/LGPD compliance in every project.']),
                ],
                [
                    'icon' => 'Heart',
                    'title' => self::pick($locale, ['pt_BR' => 'Parceria de longo prazo', 'es' => 'Asociacion de largo plazo', 'en' => 'Long-term partnership']),
                    'description' => self::pick($locale, ['pt_BR' => 'Nosso time vive o seu negócio: suporte humano e evolução contínua.', 'es' => 'Nuestro equipo vive tu negócio: soporte humano y evolucion continua.', 'en' => 'Our team lives your business: human support and continuous evolution.']),
                ],
                [
                    'icon' => 'Sparkles',
                    'title' => self::pick($locale, ['pt_BR' => 'Inovação com propósito', 'es' => 'Innovacion con proposito', 'en' => 'Innovation with purpose']),
                    'description' => self::pick($locale, ['pt_BR' => 'IA aplicada para gerar receita e cortar custos, não apenas hype.', 'es' => 'IA aplicada para generar ingresos y reducir costos, no solo hype.', 'en' => 'Applied AI to grow revenue and cut costs, not just hype.']),
                ],
            ],
            'metrics' => [
                ['label' => self::pick($locale, ['pt_BR' => 'Projetos entregues', 'es' => 'Proyectos entregados', 'en' => 'Projects delivered']), 'value' => '30+'],
                ['label' => self::pick($locale, ['pt_BR' => 'Satisfação de clientes', 'es' => 'Satisfaccion de clientes', 'en' => 'Customer satisfaction']), 'value' => '98%'],
                ['label' => self::pick($locale, ['pt_BR' => 'Disponibilidade media', 'es' => 'Disponibilidad media', 'en' => 'Average uptime']), 'value' => '99.9%'],
                ['label' => self::pick($locale, ['pt_BR' => 'Suporte especializado', 'es' => 'Soporte especializado', 'en' => 'Specialist support']), 'value' => '24/7'],
            ],
            'contact' => [
                'whatsapp' => 'https://wa.me/5512982184879?text='.rawurlencode('Olá, gostaria de falar com a WMST!'),
                'phone' => '+55 12 98218-4879',
                'email' => 'contato@wmst.com.br',
                'address' => 'Lorena - SP, Brasil',
                'hours' => self::pick($locale, ['pt_BR' => 'Seg-Sex 9h - 18h | Suporte 24/7', 'es' => 'Lun-Vie 9-18 | Soporte 24/7', 'en' => 'Mon-Fri 9am-6pm | 24/7 support']),
            ],
        ];
    }

    /**
     * Política de Privacidade (LGPD). Conteúdo versionado aqui para ficar
     * disponível nos três locales sem depender de CMS.
     *
     * @return array{updatedAt: string, intro: string, sections: array<int, array{title: string, body: array<int, string>, items: array<int, string>}>}
     */
    public static function privacyPolicy(string $locale = 'pt_BR'): array
    {
        return [
            'updatedAt' => self::pick($locale, [
                'pt_BR' => '05/08/2026',
                'es' => '05/08/2026',
                'en' => '2026-08-05',
            ]),
            'intro' => self::pick($locale, [
                'pt_BR' => 'Esta política explica como a WMST — W.M Soluções Tecnológicas coleta, usa, compartilha e protege dados pessoais em seu site, produtos e serviços, em conformidade com a Lei Geral de Proteção de Dados (Lei 13.709/2018).',
                'es' => 'Esta política explica cómo WMST — W.M Soluções Tecnológicas recopila, usa, comparte y protege datos personales en su sitio, productos y servicios, conforme a la Ley General de Protección de Datos de Brasil (Ley 13.709/2018).',
                'en' => 'This policy explains how WMST — W.M Soluções Tecnológicas collects, uses, shares and protects personal data across its website, products and services, in line with the Brazilian General Data Protection Law (Law 13.709/2018).',
            ]),
            'sections' => [
                [
                    'title' => self::pick($locale, ['pt_BR' => '1. Controlador dos dados', 'es' => '1. Responsable de los datos', 'en' => '1. Data controller']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'A WMST — W.M Soluções Tecnológicas, sediada em Lorena/SP, Brasil, é a controladora dos dados pessoais tratados por meio deste site e das plataformas que desenvolve e opera. Contato do encarregado: contato@wmst.com.br.',
                        'es' => 'WMST — W.M Soluções Tecnológicas, con sede en Lorena/SP, Brasil, es la responsable de los datos personales tratados a través de este sitio y de las plataformas que desarrolla y opera. Contacto del encargado: contato@wmst.com.br.',
                        'en' => 'WMST — W.M Soluções Tecnológicas, based in Lorena/SP, Brazil, is the controller of the personal data processed through this website and the platforms it builds and operates. Data protection contact: contato@wmst.com.br.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '2. Dados coletados e finalidades', 'es' => '2. Datos recopilados y finalidades', 'en' => '2. Data we collect and why']),
                    'body' => [],
                    'items' => [
                        self::pick($locale, [
                            'pt_BR' => 'Identificação e contato (nome, e-mail, telefone, empresa): responder solicitações de orçamento, liberar testes, prestar suporte e enviar comunicações operacionais.',
                            'es' => 'Identificación y contacto (nombre, e-mail, teléfono, empresa): responder solicitudes de presupuesto, habilitar pruebas, dar soporte y enviar comunicaciones operativas.',
                            'en' => 'Identification and contact data (name, email, phone, company): answering quote requests, enabling trials, providing support and sending operational messages.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'Dados de uso e navegação (endereço IP, páginas visitadas, origem do acesso, identificadores de dispositivo): segurança, prevenção a fraudes, métricas agregadas e melhoria do site.',
                            'es' => 'Datos de uso y navegación (dirección IP, páginas visitadas, origen del acceso, identificadores de dispositivo): seguridad, prevención de fraudes, métricas agregadas y mejora del sitio.',
                            'en' => 'Usage and browsing data (IP address, pages visited, referral source, device identifiers): security, fraud prevention, aggregate analytics and site improvement.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'Conteúdo de conversas com nossos agentes de IA: executar o atendimento solicitado, registrar o histórico e aprimorar a qualidade das respostas.',
                            'es' => 'Contenido de conversaciones con nuestros agentes de IA: ejecutar la atención solicitada, registrar el historial y mejorar la calidad de las respuestas.',
                            'en' => 'Conversation content exchanged with our AI agents: delivering the requested service, keeping history and improving answer quality.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'Dados tratados por conta de clientes: quando operamos plataformas contratadas por empresas, atuamos como operadores e tratamos os dados apenas conforme instruções do cliente controlador.',
                            'es' => 'Datos tratados por cuenta de clientes: cuando operamos plataformas contratadas por empresas, actuamos como encargados y tratamos los datos solo según instrucciones del cliente responsable.',
                            'en' => 'Data processed on behalf of customers: when we operate platforms contracted by companies, we act as processors and handle data solely under the controlling customer instructions.',
                        ]),
                    ],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '3. Bases legais', 'es' => '3. Bases legales', 'en' => '3. Legal bases']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'O tratamento se apoia na execução de contrato ou de procedimentos preliminares, no cumprimento de obrigação legal ou regulatória, no legítimo interesse (segurança e melhoria dos serviços) e, quando exigido, no consentimento — sempre revogável.',
                        'es' => 'El tratamiento se basa en la ejecución de contrato o de trámites preliminares, en el cumplimiento de obligación legal o regulatoria, en el interés legítimo (seguridad y mejora de los servicios) y, cuando corresponda, en el consentimiento — siempre revocable.',
                        'en' => 'Processing relies on contract performance or pre-contractual steps, compliance with legal or regulatory duties, legitimate interest (security and service improvement) and, where required, consent — which can always be withdrawn.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '4. Direitos do titular', 'es' => '4. Derechos del titular', 'en' => '4. Your rights']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Você pode solicitar confirmação de tratamento, acesso, correção, anonimização, bloqueio ou eliminação, portabilidade, informação sobre compartilhamentos e revogação do consentimento. Respondemos em até 15 dias corridos pelo e-mail contato@wmst.com.br.',
                        'es' => 'Puedes solicitar confirmación del tratamiento, acceso, corrección, anonimización, bloqueo o eliminación, portabilidad, información sobre compartición y revocación del consentimiento. Respondemos en hasta 15 días corridos al e-mail contato@wmst.com.br.',
                        'en' => 'You may request confirmation of processing, access, correction, anonymisation, blocking or deletion, portability, information about sharing and withdrawal of consent. We reply within 15 calendar days at contato@wmst.com.br.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '5. Compartilhamento', 'es' => '5. Compartición de datos', 'en' => '5. Sharing']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Compartilhamos dados apenas com fornecedores que sustentam a operação (hospedagem em nuvem, envio de e-mail e mensagens, provedores de modelos de IA, analytics e meios de pagamento), sempre sob contrato e instruções da WMST, ou quando houver obrigação legal ou ordem de autoridade competente.',
                        'es' => 'Compartimos datos solo con proveedores que sostienen la operación (hosting en la nube, envío de e-mails y mensajes, proveedores de modelos de IA, analytics y medios de pago), siempre bajo contrato e instrucciones de WMST, o cuando exista obligación legal u orden de autoridad competente.',
                        'en' => 'We share data only with vendors that support our operation (cloud hosting, email and messaging delivery, AI model providers, analytics and payment processors), always under contract and WMST instructions, or when required by law or a competent authority.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '6. Transferência internacional', 'es' => '6. Transferencia internacional', 'en' => '6. International transfers']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Parte da infraestrutura e dos provedores de IA que utilizamos está fora do Brasil. Nesses casos adotamos salvaguardas contratuais compatíveis com a LGPD para manter o mesmo nível de proteção.',
                        'es' => 'Parte de la infraestructura y de los proveedores de IA que utilizamos está fuera de Brasil. En esos casos adoptamos salvaguardas contractuales compatibles con la LGPD para mantener el mismo nivel de protección.',
                        'en' => 'Part of the infrastructure and AI providers we use is located outside Brazil. In those cases we apply contractual safeguards compatible with the LGPD to keep the same level of protection.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '7. Retenção e eliminação', 'es' => '7. Retención y eliminación', 'en' => '7. Retention and deletion']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Mantemos os dados pelo tempo necessário às finalidades descritas ou pelos prazos legais aplicáveis (por exemplo, registros de acesso por 6 meses e documentos fiscais por 5 anos). Encerrado o prazo, os dados são eliminados de forma segura ou anonimizados.',
                        'es' => 'Conservamos los datos por el tiempo necesario para las finalidades descritas o por los plazos legales aplicables (por ejemplo, registros de acceso por 6 meses y documentos fiscales por 5 años). Vencido el plazo, los datos se eliminan de forma segura o se anonimizan.',
                        'en' => 'We keep data for as long as the stated purposes require or for the applicable legal periods (for example, access logs for 6 months and tax records for 5 years). Once the period ends, data is securely deleted or anonymised.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '8. Segurança da informação', 'es' => '8. Seguridad de la información', 'en' => '8. Information security']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Adotamos criptografia em trânsito (HTTPS), controle de acesso por perfil, segregação de ambientes, registro de eventos, backups e revisão periódica de dependências. Nenhum sistema é totalmente imune, mas incidentes relevantes são comunicados aos titulares e à ANPD conforme a lei.',
                        'es' => 'Adoptamos cifrado en tránsito (HTTPS), control de acceso por perfil, segregación de ambientes, registro de eventos, copias de seguridad y revisión periódica de dependencias. Ningún sistema es totalmente inmune, pero los incidentes relevantes se comunican a los titulares y a la ANPD según la ley.',
                        'en' => 'We use encryption in transit (HTTPS), role-based access control, environment segregation, event logging, backups and periodic dependency reviews. No system is fully immune, but material incidents are reported to data subjects and to the Brazilian authority (ANPD) as required by law.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '9. Cookies e medição', 'es' => '9. Cookies y medición', 'en' => '9. Cookies and analytics']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Usamos cookies essenciais (sessão e segurança) e cookies de medição agregada, como Google Analytics e Search Console, para entender o uso do site. Você pode bloquear ou apagar cookies no navegador; recursos que dependem de sessão podem deixar de funcionar.',
                        'es' => 'Usamos cookies esenciales (sesión y seguridad) y cookies de medición agregada, como Google Analytics y Search Console, para entender el uso del sitio. Puedes bloquear o borrar cookies en el navegador; los recursos que dependen de la sesión pueden dejar de funcionar.',
                        'en' => 'We use essential cookies (session and security) and aggregate measurement cookies such as Google Analytics and Search Console to understand site usage. You may block or clear cookies in your browser; session-dependent features may stop working.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '10. Atualizações desta política', 'es' => '10. Actualizaciones de esta política', 'en' => '10. Updates to this policy']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Podemos atualizar esta política para refletir mudanças legais, técnicas ou operacionais. A versão vigente fica sempre nesta página, com a data de atualização no topo. Mudanças relevantes são comunicadas por e-mail ou aviso no sistema.',
                        'es' => 'Podemos actualizar esta política para reflejar cambios legales, técnicos u operativos. La versión vigente está siempre en esta página, con la fecha de actualización arriba. Los cambios relevantes se comunican por e-mail o aviso en el sistema.',
                        'en' => 'We may update this policy to reflect legal, technical or operational changes. The current version always lives on this page, with the update date at the top. Material changes are announced by email or in-app notice.',
                    ])],
                    'items' => [],
                ],
            ],
        ];
    }

    /**
     * Termos de Uso do site e das plataformas WMST.
     *
     * @return array{updatedAt: string, intro: string, sections: array<int, array{title: string, body: array<int, string>, items: array<int, string>}>}
     */
    public static function termsOfUse(string $locale = 'pt_BR'): array
    {
        return [
            'updatedAt' => self::pick($locale, [
                'pt_BR' => '05/08/2026',
                'es' => '05/08/2026',
                'en' => '2026-08-05',
            ]),
            'intro' => self::pick($locale, [
                'pt_BR' => 'Estes Termos regulam o acesso ao site da WMST — W.M Soluções Tecnológicas e o uso das plataformas, automações e agentes de IA que disponibilizamos. Ao navegar ou contratar, você concorda com as condições abaixo.',
                'es' => 'Estos Términos regulan el acceso al sitio de WMST — W.M Soluções Tecnológicas y el uso de las plataformas, automatizaciones y agentes de IA que ofrecemos. Al navegar o contratar, aceptas las condiciones siguientes.',
                'en' => 'These Terms govern access to the WMST — W.M Soluções Tecnológicas website and the use of the platforms, automations and AI agents we provide. By browsing or contracting, you agree to the conditions below.',
            ]),
            'sections' => [
                [
                    'title' => self::pick($locale, ['pt_BR' => '1. Aceitação', 'es' => '1. Aceptación', 'en' => '1. Acceptance']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'O uso do site e dos serviços implica aceitação integral destes Termos e da Política de Privacidade. Se você não concordar com alguma condição, não utilize a plataforma.',
                        'es' => 'El uso del sitio y de los servicios implica la aceptación íntegra de estos Términos y de la Política de Privacidad. Si no estás de acuerdo con alguna condición, no utilices la plataforma.',
                        'en' => 'Using the site and services means full acceptance of these Terms and of the Privacy Policy. If you disagree with any condition, do not use the platform.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '2. Objeto', 'es' => '2. Objeto', 'en' => '2. Scope']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'A WMST desenvolve software sob medida, automações, integrações e agentes de inteligência artificial, além de operar produtos próprios como Agenda Clinic, IBOX Delivery e Conecta. O escopo, prazos e valores de cada projeto são definidos em proposta ou contrato específico, que prevalece sobre estes Termos em caso de conflito.',
                        'es' => 'WMST desarrolla software a medida, automatizaciones, integraciones y agentes de inteligencia artificial, además de operar productos propios como Agenda Clinic, IBOX Delivery y Conecta. El alcance, los plazos y los valores de cada proyecto se definen en propuesta o contrato específico, que prevalece sobre estos Términos en caso de conflicto.',
                        'en' => 'WMST builds custom software, automations, integrations and AI agents, and also operates its own products such as Agenda Clinic, IBOX Delivery and Conecta. Scope, deadlines and pricing for each project are set in a specific proposal or contract, which prevails over these Terms in case of conflict.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '3. Cadastro e conta', 'es' => '3. Registro y cuenta', 'en' => '3. Account registration']),
                    'body' => [],
                    'items' => [
                        self::pick($locale, [
                            'pt_BR' => 'Informe dados verdadeiros, completos e mantidos atualizados.',
                            'es' => 'Proporciona datos verdaderos, completos y actualizados.',
                            'en' => 'Provide truthful, complete and up-to-date information.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'As credenciais são pessoais e intransferíveis; você responde pelas ações realizadas na sua conta.',
                            'es' => 'Las credenciales son personales e intransferibles; respondes por las acciones realizadas en tu cuenta.',
                            'en' => 'Credentials are personal and non-transferable; you are responsible for activity under your account.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'Comunique imediatamente qualquer suspeita de acesso não autorizado.',
                            'es' => 'Comunica de inmediato cualquier sospecha de acceso no autorizado.',
                            'en' => 'Report any suspected unauthorised access immediately.',
                        ]),
                    ],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '4. Uso permitido', 'es' => '4. Uso permitido', 'en' => '4. Acceptable use']),
                    'body' => [],
                    'items' => [
                        self::pick($locale, [
                            'pt_BR' => 'Utilizar os serviços de forma lícita, sem violar direitos de terceiros nem a legislação vigente.',
                            'es' => 'Utilizar los servicios de forma lícita, sin violar derechos de terceros ni la legislación vigente.',
                            'en' => 'Use the services lawfully, without violating third-party rights or applicable law.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'Não tentar burlar limites técnicos, aplicar engenharia reversa, extrair dados em massa ou sobrecarregar a infraestrutura.',
                            'es' => 'No intentar eludir límites técnicos, aplicar ingeniería inversa, extraer datos masivamente ni sobrecargar la infraestructura.',
                            'en' => 'Do not attempt to bypass technical limits, reverse engineer, scrape data in bulk or overload the infrastructure.',
                        ]),
                        self::pick($locale, [
                            'pt_BR' => 'Não usar os agentes de IA para spam, fraude, discriminação, conteúdo ilegal ou disparo de mensagens sem consentimento do destinatário.',
                            'es' => 'No usar los agentes de IA para spam, fraude, discriminación, contenido ilegal ni envío de mensajes sin consentimiento del destinatario.',
                            'en' => 'Do not use the AI agents for spam, fraud, discrimination, illegal content or messaging recipients without their consent.',
                        ]),
                    ],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '5. Conteúdo gerado por IA', 'es' => '5. Contenido generado por IA', 'en' => '5. AI-generated content']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Respostas produzidas por modelos de inteligência artificial podem conter imprecisões e não substituem aconselhamento profissional (médico, jurídico, contábil ou financeiro). Cabe ao usuário revisar o conteúdo antes de utilizá-lo em decisões de negócio.',
                        'es' => 'Las respuestas producidas por modelos de inteligencia artificial pueden contener imprecisiones y no sustituyen el asesoramiento profesional (médico, jurídico, contable o financiero). Corresponde al usuario revisar el contenido antes de usarlo en decisiones de negocio.',
                        'en' => 'Answers produced by AI models may contain inaccuracies and do not replace professional advice (medical, legal, accounting or financial). Users must review the output before relying on it for business decisions.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '6. Disponibilidade e suporte', 'es' => '6. Disponibilidad y soporte', 'en' => '6. Availability and support']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Trabalhamos para manter alta disponibilidade, mas o serviço pode ser interrompido para manutenção programada, correções emergenciais ou por eventos fora do nosso controle, como falhas de provedores, conectividade ou caso fortuito e força maior.',
                        'es' => 'Trabajamos para mantener alta disponibilidad, pero el servicio puede interrumpirse por mantenimiento programado, correcciones de emergencia o eventos fuera de nuestro control, como fallos de proveedores, conectividad o caso fortuito y fuerza mayor.',
                        'en' => 'We work to keep high availability, but service may be interrupted for scheduled maintenance, emergency fixes or events beyond our control such as vendor outages, connectivity issues or force majeure.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '7. Serviços de terceiros', 'es' => '7. Servicios de terceros', 'en' => '7. Third-party services']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'As plataformas podem integrar serviços de terceiros, como WhatsApp, Instagram, provedores de pagamento e modelos de IA. O uso desses serviços fica sujeito também aos termos e políticas dos respectivos fornecedores.',
                        'es' => 'Las plataformas pueden integrar servicios de terceros, como WhatsApp, Instagram, proveedores de pago y modelos de IA. El uso de esos servicios queda sujeto también a los términos y políticas de los respectivos proveedores.',
                        'en' => 'The platforms may integrate third-party services such as WhatsApp, Instagram, payment providers and AI models. Using them is also subject to those vendors terms and policies.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '8. Propriedade intelectual', 'es' => '8. Propiedad intelectual', 'en' => '8. Intellectual property']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Marca, identidade visual, código-fonte, interfaces e documentação da WMST são protegidos por direitos de propriedade intelectual. O contrato de cada projeto define a titularidade dos entregáveis; nada nestes Termos transfere licença sobre nossos produtos ou componentes reutilizáveis.',
                        'es' => 'Marca, identidad visual, código fuente, interfaces y documentación de WMST están protegidos por derechos de propiedad intelectual. El contrato de cada proyecto define la titularidad de los entregables; nada en estos Términos transfiere licencia sobre nuestros productos o componentes reutilizables.',
                        'en' => 'WMST brand, visual identity, source code, interfaces and documentation are protected by intellectual property rights. Each project contract defines ownership of the deliverables; nothing in these Terms grants a licence over our products or reusable components.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '9. Limitação de responsabilidade', 'es' => '9. Limitación de responsabilidad', 'en' => '9. Limitation of liability']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Salvo dolo, culpa grave ou disposição legal em contrário, a WMST não responde por danos indiretos, lucros cessantes ou perda de dados decorrentes do uso ou da indisponibilidade dos serviços. Direitos previstos no Código de Defesa do Consumidor permanecem preservados.',
                        'es' => 'Salvo dolo, culpa grave o disposición legal en contrario, WMST no responde por daños indirectos, lucro cesante o pérdida de datos derivados del uso o de la indisponibilidad de los servicios. Los derechos previstos en la legislación de defensa del consumidor permanecen preservados.',
                        'en' => 'Except in cases of wilful misconduct, gross negligence or where the law provides otherwise, WMST is not liable for indirect damages, lost profits or data loss arising from use or unavailability of the services. Consumer protection rights remain unaffected.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '10. Suspensão e encerramento', 'es' => '10. Suspensión y terminación', 'en' => '10. Suspension and termination']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Podemos suspender ou encerrar o acesso em caso de violação destes Termos, uso indevido da plataforma, risco à segurança ou inadimplência, mediante aviso prévio sempre que possível.',
                        'es' => 'Podemos suspender o terminar el acceso en caso de violación de estos Términos, uso indebido de la plataforma, riesgo de seguridad o falta de pago, con aviso previo siempre que sea posible.',
                        'en' => 'We may suspend or terminate access in case of breach of these Terms, misuse of the platform, security risk or non-payment, with prior notice whenever possible.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '11. Alterações destes Termos', 'es' => '11. Cambios en estos Términos', 'en' => '11. Changes to these Terms']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Estes Termos podem ser atualizados a qualquer momento. A versão vigente permanece nesta página, com a data da última atualização. O uso continuado após a publicação significa concordância com o novo texto.',
                        'es' => 'Estos Términos pueden actualizarse en cualquier momento. La versión vigente permanece en esta página, con la fecha de la última actualización. El uso continuado tras la publicación significa aceptación del nuevo texto.',
                        'en' => 'These Terms may be updated at any time. The current version stays on this page with the last update date. Continued use after publication means acceptance of the new text.',
                    ])],
                    'items' => [],
                ],
                [
                    'title' => self::pick($locale, ['pt_BR' => '12. Legislação e foro', 'es' => '12. Legislación y jurisdicción', 'en' => '12. Governing law and venue']),
                    'body' => [self::pick($locale, [
                        'pt_BR' => 'Aplica-se a legislação brasileira. Fica eleito o foro da comarca de Lorena/SP para dirimir controvérsias, salvo hipótese legal diversa.',
                        'es' => 'Se aplica la legislación brasileña. Se elige el foro de la comarca de Lorena/SP para dirimir controversias, salvo disposición legal distinta.',
                        'en' => 'Brazilian law applies. The courts of Lorena/SP, Brazil, are elected to settle disputes, unless the law requires otherwise.',
                    ])],
                    'items' => [],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, string>  $values
     */
    private static function pick(string $locale, array $values): string
    {
        return $values[$locale] ?? $values['pt_BR'];
    }
}
