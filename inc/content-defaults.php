<?php
/**
 * Default NETREEMA copy for Dynamics 365 consulting.
 *
 * @package Architect_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme mod with fallback.
 *
 * @param string $key     Setting id.
 * @param mixed  $default Default value.
 * @return mixed
 */
function architect_mod( $key, $default = '' ) {
    return get_theme_mod( $key, $default );
}

/**
 * Lines from a textarea setting.
 *
 * @param string $value Raw textarea.
 * @return array
 */
function architect_lines( $value ) {
    if ( ! $value ) {
        return array();
    }

    return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', wp_strip_all_tags( $value ) ) ) ) );
}

/**
 * Four “why NETREEMA” cards.
 *
 * @return array
 */
function architect_focus_defaults() {
    return array(
        1 => array(
            __( 'Dynamics 365, not generic IT', 'architect-theme' ),
            __( 'The practice is built around Microsoft Dynamics 365 ERP — finance, projects, and supply chain — not custom software development or generic cloud projects.', 'architect-theme' ),
        ),
        2 => array(
            __( 'Configured around real processes', 'architect-theme' ),
            __( 'Finance, operations, and project work are mapped before the system is configured, so Dynamics 365 matches how teams already run the business.', 'architect-theme' ),
        ),
        3 => array(
            __( 'Power Platform in the right place', 'architect-theme' ),
            __( 'Power Apps, Power BI, Power Automate, and Copilot extend Dynamics 365. They do not replace a well-designed ERP.', 'architect-theme' ),
        ),
        4 => array(
            __( 'Support after go-live', 'architect-theme' ),
            __( 'An implementation only holds if people can close the books, run projects, and ship orders. Training, hypercare, and ongoing support are part of the work.', 'architect-theme' ),
        ),
    );
}

/**
 * Eight Dynamics 365 / Power Platform solutions.
 *
 * @return array
 */
function architect_solutions_defaults() {
    return array(
        1 => array(
            'title'   => __( 'Dynamics 365 Finance & Operations', 'architect-theme' ),
            'text'    => __( 'Enterprise finance and operations in one ERP. Ledgers, payables, receivables, budgeting, and operational control for organizations that have outgrown disconnected systems.', 'architect-theme' ),
            'bullets' => "Financial management\nProcurement and payables\nMulti-entity operational reporting",
            'icon'    => 'fa-scale-balanced',
        ),
        2 => array(
            'title'   => __( 'Dynamics 365 Project Operations', 'architect-theme' ),
            'text'    => __( 'Sales, resourcing, project accounting, and billing in one Dynamics workspace for professional services and project-led businesses.', 'architect-theme' ),
            'bullets' => "Project accounting\nResource utilization\nTime and billing",
            'icon'    => 'fa-diagram-project',
        ),
        3 => array(
            'title'   => __( 'Supply Chain Management', 'architect-theme' ),
            'text'    => __( 'Inventory, warehousing, planning, and logistics inside Dynamics 365 so operations, finance, and fulfillment work from the same data.', 'architect-theme' ),
            'bullets' => "Inventory and warehousing\nDemand planning\nProcurement and logistics",
            'icon'    => 'fa-truck-fast',
        ),
        4 => array(
            'title'   => __( 'Dynamics 365 Business Central', 'architect-theme' ),
            'text'    => __( 'All-in-one cloud ERP for growing finance and operations teams that need control without enterprise-scale complexity.', 'architect-theme' ),
            'bullets' => "Financial management\nSales, purchasing, and inventory\nCompany-wide operational visibility",
            'icon'    => 'fa-building',
        ),
        5 => array(
            'title'   => __( 'Power Apps', 'architect-theme' ),
            'text'    => __( 'Role-specific apps on Dynamics 365 data — approvals, shop-floor capture, and department processes — without turning the ERP into a custom product.', 'architect-theme' ),
            'bullets' => "Canvas and model-driven apps\nDataverse with Dynamics 365\nRole-based processes",
            'icon'    => 'fa-mobile-screen-button',
        ),
        6 => array(
            'title'   => __( 'Power BI', 'architect-theme' ),
            'text'    => __( 'Finance, project, and supply-chain reporting from Dynamics 365 — dashboards leadership can trust because they come from the ERP, not a side spreadsheet.', 'architect-theme' ),
            'bullets' => "Financial dashboards\nProject and operations KPIs\nEmbedded ERP reports",
            'icon'    => 'fa-chart-column',
        ),
        7 => array(
            'title'   => __( 'Power Automate', 'architect-theme' ),
            'text'    => __( 'Approvals, notifications, and hand-offs that keep Dynamics 365 moving without email chains and manual re-entry.', 'architect-theme' ),
            'bullets' => "Approval workflows\nException alerts\nCross-system hand-offs",
            'icon'    => 'fa-bolt',
        ),
        8 => array(
            'title'   => __( 'Copilot', 'architect-theme' ),
            'text'    => __( 'Copilot inside Dynamics 365 and Power Platform to help teams draft, summarize, and find records faster — with the ERP remaining the system of record.', 'architect-theme' ),
            'bullets' => "In-app assistance\nProcess summaries\nGuided data entry",
            'icon'    => 'fa-wand-magic-sparkles',
        ),
    );
}

/**
 * Six-step implementation process.
 *
 * @return array
 */
function architect_process_defaults() {
    return array(
        1 => array(
            __( 'Discovery', 'architect-theme' ),
            __( 'Understand how finance, operations, and project teams work today, and where Dynamics 365 should take over from spreadsheets and legacy ERPs.', 'architect-theme' ),
        ),
        2 => array(
            __( 'Analysis', 'architect-theme' ),
            __( 'Map current processes to Finance & Operations, Business Central, Project Operations, or Supply Chain Management — then decide what to configure, and what to leave out.', 'architect-theme' ),
        ),
        3 => array(
            __( 'Design', 'architect-theme' ),
            __( 'Define the chart of accounts, dimensions, roles, warehouses, project structures, and integrations before anything is configured in the sandbox.', 'architect-theme' ),
        ),
        4 => array(
            __( 'Configuration', 'architect-theme' ),
            __( 'Configure Dynamics 365 and connected Power Platform components in a controlled environment. The team reviews progress before go-live.', 'architect-theme' ),
        ),
        5 => array(
            __( 'Go-live', 'architect-theme' ),
            __( 'Data migration, user training, cutover, and hypercare so the first month in the new system is supported, not experimental.', 'architect-theme' ),
        ),
        6 => array(
            __( 'Support', 'architect-theme' ),
            __( 'Ongoing support, month-end help, and measured enhancements as the business changes — so the ERP stays usable after the project team leaves.', 'architect-theme' ),
        ),
    );
}

/**
 * Homepage FAQ items.
 *
 * @return array
 */
function architect_faq_defaults() {
    return array(
        1 => array(
            __( 'What does NETREEMA implement?', 'architect-theme' ),
            __( 'Microsoft Dynamics 365 Finance & Operations, Project Operations, Supply Chain Management, and Business Central — plus Power Apps, Power BI, Power Automate, and Copilot that sit around those ERPs.', 'architect-theme' ),
        ),
        2 => array(
            __( 'Do you build custom software or generic cloud platforms?', 'architect-theme' ),
            __( 'No. NETREEMA is a Dynamics 365 consulting practice. The work is implementation, configuration, reporting, automation, and support on Microsoft business applications — not custom software development or generic cloud engineering.', 'architect-theme' ),
        ),
        3 => array(
            __( 'How do you choose between Business Central and Finance & Operations?', 'architect-theme' ),
            __( 'Business Central fits growing mid-market finance and operations. Finance & Operations, with Supply Chain Management, fits more complex, multi-entity, or manufacturing-scale operations. The recommendation follows process complexity, not a product quota.', 'architect-theme' ),
        ),
        4 => array(
            __( 'Where do Power Apps, Power BI, and Power Automate fit?', 'architect-theme' ),
            __( 'They extend Dynamics 365: apps for specific roles, reports for leadership, and flows for approvals. They should not become a second ERP. Copilot is used the same way — assistance inside the system of record, not a parallel process.', 'architect-theme' ),
        ),
        5 => array(
            __( 'What does an implementation typically include?', 'architect-theme' ),
            __( 'Discovery, process mapping, solution design, configuration, data migration, training, go-live, and post-go-live support. Scope is agreed before configuration starts.', 'architect-theme' ),
        ),
        6 => array(
            __( 'Can you support a Dynamics 365 system that is already live?', 'architect-theme' ),
            __( 'Yes. Many engagements start with an existing Business Central or Finance & Operations environment that needs cleanup, reporting, training, or Power Platform work. Add current contact details in Customize so teams can reach NETREEMA directly.', 'architect-theme' ),
        ),
    );
}

/**
 * Article categories used on the knowledge hub.
 *
 * @return array
 */
function architect_article_category_names() {
    return array(
        'Finance & Operations',
        'Project Operations',
        'Supply Chain Management',
        'Business Central',
        'Power Apps',
        'Power BI',
        'Power Automate',
        'Copilot',
    );
}
