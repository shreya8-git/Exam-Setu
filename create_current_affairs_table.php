<?php
require_once 'includes/config.php';

function tableExists(PDO $pdo, string $tableName): bool {
	$stmt = $pdo->prepare("SHOW TABLES LIKE ?");
	$stmt->execute([$tableName]);
	return $stmt->rowCount() > 0;
}

try {
	$pdo = getDBConnection();
	echo "<h2>Current Affairs: Setup</h2>";

	if (!tableExists($pdo, 'current_affairs')) {
		echo "<p>Table 'current_affairs' not found. Creating...</p>";

		$pdo->exec("CREATE TABLE current_affairs (
			id INT PRIMARY KEY AUTO_INCREMENT,
			title VARCHAR(255) NOT NULL,
			summary TEXT NOT NULL,
			full_content TEXT NULL,
			category ENUM('National','International','Karnataka','UPSC','KAS','Other') DEFAULT 'National',
			importance ENUM('Low','Medium','High') DEFAULT 'Medium',
			date DATE NOT NULL,
			source VARCHAR(150) NULL,
			source_link VARCHAR(500) NULL,
			is_featured TINYINT(1) DEFAULT 0,
			is_active TINYINT(1) DEFAULT 1,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
		)");

		$pdo->exec("CREATE INDEX idx_current_affairs_date ON current_affairs(date)");
		$pdo->exec("CREATE INDEX idx_current_affairs_category ON current_affairs(category)");
		$pdo->exec("CREATE INDEX idx_current_affairs_importance ON current_affairs(importance)");

		echo "<p style='color:green'>✓ Table created.</p>";

		// Seed minimal sample data (10 items across categories)
		$seed = $pdo->prepare("INSERT INTO current_affairs
			(title, summary, full_content, category, importance, date, source, source_link, is_featured)
			VALUES
			(?,?,?,?,?,?,?,?,?)");

		$today = new DateTime();
		$items = [
			['Union Budget Highlights', 'Key announcements from the latest Union Budget including fiscal deficit targets and sectoral allocations.', 'Detailed analysis of allocations to infrastructure, health, and education with fiscal projections.', 'National', 'High', $today->format('Y-m-d'), 'PIB', 'https://pib.gov.in', 1],
			['Monetary Policy Review', 'RBI keeps repo rate unchanged; stance remains focused on withdrawal of accommodation.', 'Committee voted 5-1; growth and inflation outlook updated.', 'National', 'Medium', $today->modify('-2 day')->format('Y-m-d'), 'RBI', 'https://rbi.org.in', 1],
			['India signs climate pact', 'India signs a new agreement on climate action at global summit.', 'Agreement focuses on renewable energy transition and climate finance.', 'International', 'High', (new DateTime('-5 day'))->format('Y-m-d'), 'UNFCCC', 'https://unfccc.int', 0],
			['Karnataka releases new policy', 'Karnataka announces a new start-up policy to boost innovation.', 'Policy includes incentives, incubation support, and skilling programs.', 'Karnataka', 'Medium', (new DateTime('-7 day'))->format('Y-m-d'), 'GoK', 'https://karnataka.gov.in', 0],
			['UPSC Prelims notification', 'UPSC releases the Prelims schedule and important dates.', 'Application window, exam dates, and eligibility details announced.', 'UPSC', 'High', (new DateTime('-10 day'))->format('Y-m-d'), 'UPSC', 'https://upsc.gov.in', 1],
			['KPSC exam calendar', 'KPSC publishes tentative exam calendar for the year.', 'Includes group-wise vacancies and tentative timelines.', 'KAS', 'Medium', (new DateTime('-12 day'))->format('Y-m-d'), 'KPSC', 'https://kpsc.kar.nic.in', 0],
			['GST collections hit record', 'Monthly GST collections reach a record high indicating robust economic activity.', 'Break-up across IGST, CGST, SGST and sector-wise performance.', 'National', 'High', (new DateTime('-14 day'))->format('Y-m-d'), 'Press Release', '', 0],
			['India–EU trade talks', 'Progress reported in India–EU free trade agreement negotiations.', 'Discussions include market access and standards harmonization.', 'International', 'Medium', (new DateTime('-15 day'))->format('Y-m-d'), 'MEA', 'https://mea.gov.in', 0],
			['Bengaluru metro expansion', 'New metro line inaugurated improving urban connectivity.', 'Phase-wise details, ridership projections, and urban impact.', 'Karnataka', 'Low', (new DateTime('-20 day'))->format('Y-m-d'), 'BMRCL', 'https://english.bmrc.co.in', 0],
			['National Education Policy update', 'Stakeholder consultations begin for NEP implementation roadmap.', 'Focus on foundational literacy, teacher training, and digital learning.', 'National', 'Medium', (new DateTime('-22 day'))->format('Y-m-d'), 'MoE', 'https://www.education.gov.in', 0],
		];

		foreach ($items as $row) {
			$seed->execute($row);
		}

		echo "<p style='color:green'>✓ Seed data inserted (" . count($items) . " rows).</p>";
	} else {
		echo "<p style='color:green'>Table 'current_affairs' already exists. No action taken.</p>";
	}

	// Show quick counts
	$count = $pdo->query("SELECT COUNT(*) AS c FROM current_affairs")->fetchColumn();
	echo "<p>Total current affairs rows: <strong>{$count}</strong></p>";
	echo "<p><a href='current-affairs.php' class='btn btn-primary'>View Current Affairs</a></p>";

} catch (Throwable $e) {
	echo "<p style='color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
