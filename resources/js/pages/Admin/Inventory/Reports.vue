<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import BarChart from '@/components/charts/BarChart.vue';
import DoughnutChart from '@/components/charts/DoughnutChart.vue';
import LineChart from '@/components/charts/LineChart.vue';
import { ArrowLeft, Download, TrendingUp, TrendingDown, Package, DollarSign } from 'lucide-vue-next';

interface CategoryStat {
    category: string;
    count: number;
    total_value: number;
}

interface MonthlyTransaction {
    month: string;
    in: number;
    out: number;
}

interface TopItem {
    id: number;
    name: string;
    category: string;
    transaction_count: number;
    total_quantity: number;
}

interface ReportStats {
    total_items: number;
    total_value: number;
    total_transactions: number;
    items_added: number;
    items_removed: number;
}

interface Props {
    stats: ReportStats;
    categoryStats: CategoryStat[];
    monthlyTransactions: MonthlyTransaction[];
    topMovingItems: TopItem[];
    lowTurnoverItems: TopItem[];
}

const props = defineProps<Props>();

// Prepare chart data
const categoryChartData = computed(() => {
    const labels = props.categoryStats.map(stat => stat.category);
    const data = props.categoryStats.map(stat => stat.count);
    return { labels, data };
});

const categoryValueChartData = computed(() => {
    const labels = props.categoryStats.map(stat => stat.category);
    const datasets = [{
        label: 'Valeur par catégorie (EUR)',
        data: props.categoryStats.map(stat => stat.total_value),
        backgroundColor: 'rgba(59, 130, 246, 0.8)',
    }];
    return { labels, datasets };
});

const transactionChartData = computed(() => {
    const labels = props.monthlyTransactions.map(trans => {
        const [year, month] = trans.month.split('-');
        return new Date(parseInt(year), parseInt(month) - 1).toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });
    });
    const datasets = [
        {
            label: 'Entrées',
            data: props.monthlyTransactions.map(trans => trans.in),
            borderColor: 'rgb(16, 185, 129)',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
        },
        {
            label: 'Sorties',
            data: props.monthlyTransactions.map(trans => trans.out),
            borderColor: 'rgb(239, 68, 68)',
            backgroundColor: 'rgba(239, 68, 68, 0.1)',
        },
    ];
    return { labels, datasets };
});

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
};

const exportReport = () => {
    // Logic to export report as PDF or Excel
    window.location.href = '/admin/inventory/reports/export';
};
</script>

<template>
    <Head title="Rapports Inventaire" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Rapports Inventaire</h1>
                    <p class="text-muted-foreground">Analyses et statistiques détaillées</p>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="exportReport">
                        <Download class="mr-2 h-4 w-4" />
                        Exporter
                    </Button>
                    <Link href="/admin/inventory">
                        <Button variant="outline">
                            <ArrowLeft class="mr-2 h-4 w-4" />
                            Retour
                        </Button>
                    </Link>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Articles</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_items }}</div>
                        <p class="text-xs text-muted-foreground">articles uniques</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Valeur Totale</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(stats.total_value) }}</div>
                        <p class="text-xs text-muted-foreground">valeur inventaire</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Transactions</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stats.total_transactions }}</div>
                        <p class="text-xs text-muted-foreground">mouvements totaux</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Entrées</CardTitle>
                        <TrendingUp class="h-4 w-4 text-green-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">{{ stats.items_added }}</div>
                        <p class="text-xs text-muted-foreground">articles ajoutés</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Sorties</CardTitle>
                        <TrendingDown class="h-4 w-4 text-red-500" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">{{ stats.items_removed }}</div>
                        <p class="text-xs text-muted-foreground">articles retirés</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Category Distribution -->
                <Card>
                    <CardHeader>
                        <CardTitle>Distribution par Catégorie</CardTitle>
                        <CardDescription>Nombre d'articles par catégorie</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart
                            v-if="categoryChartData.labels.length > 0"
                            :labels="categoryChartData.labels"
                            :data="categoryChartData.data"
                            :height="300"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            Aucune donnée disponible
                        </div>
                    </CardContent>
                </Card>

                <!-- Category Value -->
                <Card>
                    <CardHeader>
                        <CardTitle>Valeur par Catégorie</CardTitle>
                        <CardDescription>Valeur totale par catégorie</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <BarChart
                            v-if="categoryValueChartData.labels.length > 0"
                            :labels="categoryValueChartData.labels"
                            :datasets="categoryValueChartData.datasets"
                            :height="300"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            Aucune donnée disponible
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Transaction Trends -->
            <Card>
                <CardHeader>
                    <CardTitle>Tendances des Mouvements</CardTitle>
                    <CardDescription>Évolution des entrées et sorties sur 12 mois</CardDescription>
                </CardHeader>
                <CardContent>
                    <LineChart
                        v-if="transactionChartData.labels.length > 0"
                        :labels="transactionChartData.labels"
                        :datasets="transactionChartData.datasets"
                        :height="300"
                    />
                    <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                        Aucune donnée disponible
                    </div>
                </CardContent>
            </Card>

            <!-- Top Moving Items -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Most Active Items -->
                <Card>
                    <CardHeader>
                        <CardTitle>Articles les Plus Actifs</CardTitle>
                        <CardDescription>Articles avec le plus de mouvements</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="(item, index) in topMovingItems"
                                :key="item.id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div class="flex items-center gap-3">
                                    <Badge variant="outline" class="h-8 w-8 rounded-full p-0 flex items-center justify-center">
                                        {{ index + 1 }}
                                    </Badge>
                                    <div>
                                        <p class="text-sm font-medium">{{ item.name }}</p>
                                        <p class="text-xs text-muted-foreground">{{ item.category }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold">{{ item.transaction_count }}</p>
                                    <p class="text-xs text-muted-foreground">transactions</p>
                                </div>
                            </div>
                            <div v-if="topMovingItems.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                Aucune donnée disponible
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Low Turnover Items -->
                <Card>
                    <CardHeader>
                        <CardTitle>Articles à Faible Rotation</CardTitle>
                        <CardDescription>Articles avec peu de mouvements</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="item in lowTurnoverItems"
                                :key="item.id"
                                class="flex items-center justify-between border-b pb-3 last:border-0"
                            >
                                <div>
                                    <p class="text-sm font-medium">{{ item.name }}</p>
                                    <p class="text-xs text-muted-foreground">{{ item.category }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-amber-600">{{ item.transaction_count }}</p>
                                    <p class="text-xs text-muted-foreground">transactions</p>
                                </div>
                            </div>
                            <div v-if="lowTurnoverItems.length === 0" class="text-center text-sm text-muted-foreground py-8">
                                Aucune donnée disponible
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Category Details Table -->
            <Card>
                <CardHeader>
                    <CardTitle>Détails par Catégorie</CardTitle>
                    <CardDescription>Statistiques détaillées par catégorie</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-3">
                        <div
                            v-for="category in categoryStats"
                            :key="category.category"
                            class="flex items-center justify-between border-b pb-3 last:border-0"
                        >
                            <div class="flex-1">
                                <p class="text-sm font-medium">{{ category.category }}</p>
                            </div>
                            <div class="flex gap-8 text-right">
                                <div>
                                    <p class="text-xs text-muted-foreground">Articles</p>
                                    <p class="text-sm font-bold">{{ category.count }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-muted-foreground">Valeur</p>
                                    <p class="text-sm font-bold">{{ formatCurrency(category.total_value) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
