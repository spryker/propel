<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Propel\Communication\Console;

use Codeception\Test\Unit;
use Psr\Log\LoggerInterface;
use Spryker\Zed\Propel\Communication\Console\EntityTransferGeneratorConsole;
use Spryker\Zed\Propel\Dependency\Facade\PropelToTransferFacadeInterface;
use Spryker\Zed\Propel\PropelDependencyProvider;
use SprykerTest\Zed\Propel\PropelCommunicationTester;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Propel
 * @group Communication
 * @group Console
 * @group EntityTransferGeneratorConsoleTest
 * Add your own group annotations below this line
 */
class EntityTransferGeneratorConsoleTest extends Unit
{
    protected const string SUMMARY_MESSAGE = 'Transfer files: 0 created, 0 updated, 0 removed, 1 up to date.';

    protected const string FILE_MESSAGE = 'SpyFooEntityTransfer.php was updated';

    protected PropelCommunicationTester $tester;

    public function testExecuteGeneratesEntityTransfersWithoutDeletingThemFirst(): void
    {
        // Arrange
        $transferFacadeMock = $this->createMock(PropelToTransferFacadeInterface::class);
        $transferFacadeMock
            ->expects($this->never())
            ->method('deleteGeneratedEntityTransferObjects');
        $transferFacadeMock
            ->expects($this->once())
            ->method('generateEntityTransferObjects');
        $this->tester->setDependency(PropelDependencyProvider::FACADE_TRANSFER, $transferFacadeMock);

        $commandTester = $this->tester->getEntityTransferGeneratorConsoleCommandTester();

        // Act
        $commandTester->execute([]);

        // Assert
        $this->assertSame(EntityTransferGeneratorConsole::CODE_SUCCESS, $commandTester->getStatusCode());
    }

    public function testExecuteShowsGenerationSummaryAtNormalVerbosity(): void
    {
        // Arrange
        $transferFacadeMock = $this->createMock(PropelToTransferFacadeInterface::class);
        $transferFacadeMock
            ->method('generateEntityTransferObjects')
            ->willReturnCallback(function (LoggerInterface $messenger): void {
                $messenger->notice(static::SUMMARY_MESSAGE);
                $messenger->info(static::FILE_MESSAGE);
            });
        $this->tester->setDependency(PropelDependencyProvider::FACADE_TRANSFER, $transferFacadeMock);

        $commandTester = $this->tester->getEntityTransferGeneratorConsoleCommandTester();

        // Act
        $commandTester->execute([], ['verbosity' => OutputInterface::VERBOSITY_NORMAL]);

        // Assert
        $this->assertStringContainsString(static::SUMMARY_MESSAGE, $commandTester->getDisplay());
        $this->assertStringNotContainsString(static::FILE_MESSAGE, $commandTester->getDisplay());
    }
}
